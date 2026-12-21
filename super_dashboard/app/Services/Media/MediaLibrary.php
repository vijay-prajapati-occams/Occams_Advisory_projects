<?php

namespace App\Services\Media;

use App\Jobs\GenerateMediaVariants;
use App\Models\MediaAsset;
use enshrined\svgSanitize\Sanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * The only way files enter, change in or leave the media library.
 *
 *  - type is decided from the file's real content (finfo), never from its name or the client's claim
 *  - stored under random names, so uploads cannot overwrite each other or be guessed
 *  - SVGs are sanitised (scripts, event handlers, external references removed) before storage
 *  - raster originals are re-encoded when scaled, which also strips embedded metadata
 */
class MediaLibrary
{
    public function disk(): string
    {
        return (string) config('media.disk', 'public');
    }

    /** @param array{title?: ?string, alt_text?: ?string, caption?: ?string, folder?: ?string, credit?: ?string, source_url?: ?string} $meta */
    public function storeUpload(UploadedFile $file, array $meta = [], ?int $agencyId = null, ?int $userId = null): MediaAsset
    {
        return $this->store(
            contents: (string) file_get_contents($file->getRealPath()),
            originalName: $file->getClientOriginalName(),
            meta: $meta,
            agencyId: $agencyId,
            userId: $userId,
            queueVariants: true,
        );
    }

    /** Import a trusted local file (seeders, migrations of existing content). Variants are built immediately. */
    public function importFromPath(string $path, array $meta = [], ?int $agencyId = null): MediaAsset
    {
        return $this->store((string) file_get_contents($path), basename($path), $meta, $agencyId, null, queueVariants: false);
    }

    public function store(string $contents, string $originalName, array $meta, ?int $agencyId, ?int $userId, bool $queueVariants): MediaAsset
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) ?: 'application/octet-stream';
        $mime = $this->normaliseMime($mime, $contents);

        $kind = match (true) {
            in_array($mime, config('media.image_mimes'), true) => 'image',
            in_array($mime, config('media.video_mimes'), true) => 'video',
            default => throw ValidationException::withMessages(['file' => 'This file type is not allowed. Upload JPG, PNG, WebP, AVIF, SVG, MP4 or WebM.']),
        };

        [$width, $height] = [null, null];

        if ($mime === 'image/svg+xml') {
            $contents = $this->sanitiseSvg($contents);
        } elseif ($kind === 'image') {
            [$contents, $width, $height] = $this->normaliseRaster($contents, $mime);
        }

        $checksum = hash('sha256', $contents);
        $extension = $this->extensionFor($mime);
        $filename = Str::uuid()->toString().'.'.$extension;
        $path = 'media/'.($agencyId ? 'agency-'.$agencyId : 'shared').'/'.date('Y/m').'/'.$filename;

        Storage::disk($this->disk())->put($path, $contents, ['visibility' => 'public', 'ContentType' => $mime]);

        $asset = MediaAsset::create([
            'agency_id' => $agencyId,
            'disk' => $this->disk(),
            'path' => $path,
            'filename' => $filename,
            'original_name' => Str::limit(basename($originalName), 200, ''),
            'mime_type' => $mime,
            'kind' => $kind,
            'size' => strlen($contents),
            'width' => $width,
            'height' => $height,
            'title' => $meta['title'] ?? Str::of(pathinfo($originalName, PATHINFO_FILENAME))->replace(['-', '_'], ' ')->title()->limit(120, '')->toString(),
            'alt_text' => $meta['alt_text'] ?? null,
            'caption' => $meta['caption'] ?? null,
            'credit' => $meta['credit'] ?? null,
            'source_url' => $meta['source_url'] ?? null,
            'folder' => $meta['folder'] ?? 'general',
            'tags' => $meta['tags'] ?? null,
            'checksum' => $checksum,
            'uploaded_by' => $userId,
        ]);

        if ($kind === 'image' && $mime !== 'image/svg+xml') {
            $queueVariants ? GenerateMediaVariants::dispatch($asset->id) : $this->generateVariants($asset);
        }

        return $asset;
    }

    /** Build the responsive WebP variants for a raster image. Safe to run more than once. */
    public function generateVariants(MediaAsset $asset): MediaAsset
    {
        if (! $asset->isImage() || $asset->isVector()) {
            return $asset;
        }

        $disk = Storage::disk($asset->disk);
        $source = $disk->get($asset->path);

        if ($source === null) {
            return $asset;
        }

        $this->deleteVariantFiles($asset);

        $variants = [];
        $base = preg_replace('/\.[a-z0-9]+$/i', '', $asset->path);

        foreach (config('media.variant_widths') as $width) {
            if ($asset->width !== null && $width > $asset->width) {
                continue; // never upscale
            }

            $encoded = $this->manager()->decodeBinary($source)->scaleDown(width: $width)
                ->encode(new WebpEncoder(quality: (int) config('media.variant_quality', 78)));

            $variantPath = "$base-$width.webp";
            $disk->put($variantPath, (string) $encoded, ['visibility' => 'public', 'ContentType' => 'image/webp']);
            $variants[(string) $width] = $variantPath;
        }

        // Always provide at least one optimised variant, even for small images.
        if ($variants === [] && $asset->width) {
            $encoded = $this->manager()->decodeBinary($source)->encode(new WebpEncoder(quality: (int) config('media.variant_quality', 78)));
            $variantPath = "$base-{$asset->width}.webp";
            $disk->put($variantPath, (string) $encoded, ['visibility' => 'public', 'ContentType' => 'image/webp']);
            $variants[(string) $asset->width] = $variantPath;
        }

        $asset->forceFill(['variants' => $variants ?: null])->save();

        return $asset;
    }

    /** Swap the file behind an asset while keeping its id (and therefore every reference to it). */
    public function replace(MediaAsset $asset, UploadedFile $file): MediaAsset
    {
        $replacement = $this->storeUpload($file, ['folder' => $asset->folder], $asset->agency_id, auth()->id());

        $this->deleteFiles($asset);

        $asset->forceFill([
            'path' => $replacement->path,
            'filename' => $replacement->filename,
            'original_name' => $replacement->original_name,
            'mime_type' => $replacement->mime_type,
            'kind' => $replacement->kind,
            'size' => $replacement->size,
            'width' => $replacement->width,
            'height' => $replacement->height,
            'checksum' => $replacement->checksum,
            'variants' => null,
        ])->save();

        // The temporary row is discarded without touching the files it handed over.
        $replacement->forceDelete();

        return $this->generateVariants($asset);
    }

    /** Crop a raster image in place (pixel coordinates on the original). */
    public function crop(MediaAsset $asset, int $x, int $y, int $width, int $height): MediaAsset
    {
        if (! $asset->isImage() || $asset->isVector()) {
            throw ValidationException::withMessages(['file' => 'Only raster images can be cropped.']);
        }

        $disk = Storage::disk($asset->disk);
        $image = $this->manager()->decodeBinary((string) $disk->get($asset->path));

        $x = max(0, min($x, $image->width() - 1));
        $y = max(0, min($y, $image->height() - 1));
        $width = max(1, min($width, $image->width() - $x));
        $height = max(1, min($height, $image->height() - $y));

        $image->crop($width, $height, $x, $y);

        $contents = (string) $image->encode($this->encoderFor($asset->mime_type));
        $disk->put($asset->path, $contents, ['visibility' => 'public', 'ContentType' => $asset->mime_type]);

        $asset->forceFill([
            'width' => $width, 'height' => $height, 'size' => strlen($contents), 'checksum' => hash('sha256', $contents),
        ])->save();

        return $this->generateVariants($asset);
    }

    /** Permanently remove an asset and its files. Callers must check MediaUsage first. */
    public function delete(MediaAsset $asset): void
    {
        $this->deleteFiles($asset);
        $asset->forceDelete();
    }

    private function deleteFiles(MediaAsset $asset): void
    {
        $this->deleteVariantFiles($asset);
        Storage::disk($asset->disk)->delete($asset->path);
    }

    private function deleteVariantFiles(MediaAsset $asset): void
    {
        if (! empty($asset->variants)) {
            Storage::disk($asset->disk)->delete(array_values($asset->variants));
        }
    }

    /** @return array{0: string, 1: int, 2: int} contents, width, height */
    private function normaliseRaster(string $contents, string $mime): array
    {
        try {
            $image = $this->manager()->decodeBinary($contents);
        } catch (\Throwable) {
            throw ValidationException::withMessages(['file' => 'The image could not be read. It may be corrupted.']);
        }

        $max = (int) config('media.max_dimension', 3200);

        if ($image->width() > $max || $image->height() > $max) {
            $image->scaleDown(width: $max, height: $max);
            $contents = (string) $image->encode($this->encoderFor($mime));
        }

        return [$contents, $image->width(), $image->height()];
    }

    private function sanitiseSvg(string $contents): string
    {
        $sanitizer = new Sanitizer;
        $sanitizer->removeRemoteReferences(true);
        $sanitizer->minify(true);

        $clean = $sanitizer->sanitize($contents);

        if ($clean === false || trim((string) $clean) === '') {
            throw ValidationException::withMessages(['file' => 'This SVG could not be made safe and was rejected.']);
        }

        return (string) $clean;
    }

    private function normaliseMime(string $mime, string $contents): string
    {
        // finfo reports SVGs inconsistently; confirm by structure, never by extension.
        if (in_array($mime, ['image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html'], true)
            && preg_match('/<svg[\s>]/i', substr($contents, 0, 2048))) {
            return 'image/svg+xml';
        }

        return $mime === 'image/jpg' ? 'image/jpeg' : $mime;
    }

    private function extensionFor(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif',
            'image/svg+xml' => 'svg', 'video/mp4' => 'mp4', 'video/webm' => 'webm',
            default => 'bin',
        };
    }

    private function encoderFor(string $mime): JpegEncoder|PngEncoder|WebpEncoder
    {
        return match ($mime) {
            'image/png' => new PngEncoder,
            'image/webp', 'image/avif' => new WebpEncoder(quality: 86),
            default => new JpegEncoder(quality: 86),
        };
    }

    private function manager(): ImageManager
    {
        return new ImageManager(Driver::class);
    }
}
