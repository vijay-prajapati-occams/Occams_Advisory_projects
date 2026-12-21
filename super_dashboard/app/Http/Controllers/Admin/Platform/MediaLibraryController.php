<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Platform\UpdateMediaRequest;
use App\Models\Agency;
use App\Models\MediaAsset;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Media\MediaLibrary;
use App\Services\Media\MediaUsage;
use App\Support\Admin\TableQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Media Library screen. Uploads go through MediaApiController (admin.media.upload);
 * everything that changes or removes a file goes through MediaLibrary.
 *
 * Access: the shared library is visible to every media manager but can only be changed by
 * Super Admins / catalogue managers; agency files are limited to the user's own agencies.
 */
class MediaLibraryController extends AdminController
{
    public function __construct(private readonly MediaLibrary $library, private readonly MediaUsage $usage, private readonly AuditLogger $audit) {}

    public function index(Request $request): Response
    {
        $this->authorizePermission('media.manage');

        $user = $request->user();
        $scope = $request->query('scope');
        $kind = $request->query('kind');
        $used = $request->query('usage');

        if (is_string($scope) && ctype_digit($scope)) {
            abort_unless($user->canAccessAgency((int) $scope), 403);
        }

        $query = MediaAsset::query()->visibleTo($user)->inLibrary()->with('agency:id,name')
            ->search($request->query('search'))
            ->when($scope === 'shared', fn ($q) => $q->whereNull('media_assets.agency_id'))
            ->when(is_string($scope) && ctype_digit($scope), fn ($q) => $q->where('media_assets.agency_id', (int) $scope))
            ->when(is_string($request->query('folder')) && $request->query('folder') !== '', fn ($q) => $q->where('media_assets.folder', $request->query('folder')))
            ->when(in_array($kind, ['image', 'video'], true), fn ($q) => $q->where('media_assets.kind', $kind))
            ->when(in_array($used, ['used', 'unused'], true), fn ($q) => $this->usage->constrain($q, $used === 'used'));

        $assets = TableQuery::for($query, $request)
            ->sortable(['created_at', 'name' => 'title', 'size', 'folder'], default: '-created_at')
            ->paginate(24);

        $counts = $this->usage->counts($assets->getCollection()->modelKeys());
        $assets->through(fn (MediaAsset $asset) => $this->row($asset, $user, $counts[$asset->id] ?? 0));

        $totals = MediaAsset::query()->visibleTo($user)->inLibrary()->toBase()
            ->selectRaw('count(*) as files, coalesce(sum(size), 0) as bytes')
            ->selectRaw('count(*) filter (where agency_id is null) as shared_files, coalesce(sum(size) filter (where agency_id is null), 0) as shared_bytes')
            ->first();

        return Inertia::render('Media/Index', [
            'assets' => $assets,
            'filters' => TableQuery::filters($request, ['search', 'scope', 'folder', 'kind', 'usage']),
            'agencies' => Agency::query()->accessibleBy($user)->orderBy('name')->get(['id', 'name'])
                ->map(fn (Agency $agency) => ['value' => $agency->id, 'label' => $agency->name]),
            'folders' => MediaAsset::query()->visibleTo($user)->inLibrary()->distinct()->orderBy('folder')->pluck('folder'),
            'totals' => [
                'files' => (int) $totals->files,
                'bytes' => (int) $totals->bytes,
                'shared_files' => (int) $totals->shared_files,
                'shared_bytes' => (int) $totals->shared_bytes,
                'agency_files' => (int) $totals->files - (int) $totals->shared_files,
                'agency_bytes' => (int) $totals->bytes - (int) $totals->shared_bytes,
            ],
            'can' => [
                'manage_shared' => $this->canManageShared($user),
            ],
            'limits' => [
                'image_mb' => (int) round(config('media.max_image_kb') / 1024),
                'video_mb' => (int) round(config('media.max_video_kb') / 1024),
                'accept' => [...config('media.image_mimes'), ...config('media.video_mimes')],
            ],
        ]);
    }

    /** Full detail for the drawer: metadata, responsive variants and every place the file is used. */
    public function show(Request $request, MediaAsset $asset): JsonResponse
    {
        $this->authorizeView($request->user(), $asset);

        return response()->json(['data' => $this->detail($asset, $request->user())]);
    }

    public function update(UpdateMediaRequest $request, MediaAsset $asset): JsonResponse
    {
        $this->authorizeEdit($request->user(), $asset);

        $asset->fill($request->metadata());
        $changes = collect($asset->getDirty())->map(fn ($to, $key) => [
            'from' => is_array($asset->getOriginal($key)) ? implode(', ', $asset->getOriginal($key)) : $asset->getOriginal($key),
            'to' => $key === 'tags' ? implode(', ', (array) $asset->tags) : $to,
        ])->all();

        if ($changes !== []) {
            $asset->save();
            $this->audit->record('media.updated', "Media file \"{$this->name($asset)}\" updated", $asset, $asset->agency_id, $changes);
            $this->touchSites($asset);
        }

        return response()->json(['data' => $this->detail($asset, $request->user()), 'message' => 'File details saved.']);
    }

    /** Crop in place. Coordinates are pixels on the stored original. */
    public function crop(Request $request, MediaAsset $asset): JsonResponse
    {
        $this->authorizeEdit($request->user(), $asset);

        $data = $request->validate([
            'x' => ['required', 'integer', 'min:0', 'max:100000'],
            'y' => ['required', 'integer', 'min:0', 'max:100000'],
            'width' => ['required', 'integer', 'min:1', 'max:100000'],
            'height' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $before = "{$asset->width}×{$asset->height}";
        $asset = $this->library->crop($asset, $data['x'], $data['y'], $data['width'], $data['height']);
        $asset->touch();   // new cache-busting version for previews

        $this->audit->record('media.cropped', "Media file \"{$this->name($asset)}\" cropped", $asset, $asset->agency_id,
            ['dimensions' => ['from' => $before, 'to' => "{$asset->width}×{$asset->height}"]]);
        $this->touchSites($asset);

        return response()->json(['data' => $this->detail($asset, $request->user()), 'message' => 'Image cropped. Responsive variants were regenerated.']);
    }

    /** Swap the file while keeping the asset id, so every place that uses it shows the new file. */
    public function replace(Request $request, MediaAsset $asset): JsonResponse
    {
        $this->authorizeEdit($request->user(), $asset);

        $request->validate(['file' => ['required', 'file', 'max:'.config('media.max_video_kb')]]);

        $file = $request->file('file');
        $isImage = str_starts_with((string) $file->getMimeType(), 'image/');

        if ($asset->isImage() !== $isImage) {
            return response()->json(['message' => 'Replace an image with an image and a video with a video.', 'errors' => ['file' => ['Replace an image with an image and a video with a video.']]], 422);
        }

        if ($isImage && $file->getSize() > config('media.max_image_kb') * 1024) {
            $message = 'Images must be smaller than '.round(config('media.max_image_kb') / 1024).' MB.';

            return response()->json(['message' => $message, 'errors' => ['file' => [$message]]], 422);
        }

        $before = $asset->original_name;
        $asset = $this->library->replace($asset, $file);
        $asset->touch();

        $this->audit->record('media.replaced', "Media file \"{$this->name($asset)}\" replaced", $asset, $asset->agency_id,
            ['file' => ['from' => $before, 'to' => $asset->original_name]]);
        $this->touchSites($asset);

        return response()->json(['data' => $this->detail($asset, $request->user()), 'message' => 'File replaced. Every place that uses it now shows the new file.']);
    }

    public function destroy(Request $request, MediaAsset $asset): RedirectResponse
    {
        $this->authorizeEdit($request->user(), $asset);

        $usage = $this->usage->for($asset);

        if ($usage !== []) {
            $where = collect($usage)->map(fn (array $row) => "{$row['label']} ({$row['count']})")->implode(', ');

            return back()->with('error', "\"{$this->name($asset)}\" is in use and was not deleted. Used as: $where.");
        }

        $name = $this->name($asset);
        $this->audit->record('media.deleted', "Media file \"$name\" deleted", $asset, $asset->agency_id);
        $this->library->delete($asset);

        return back()->with('success', "\"$name\" was deleted.");
    }

    /** Deletes the unused files in the selection; files in use (or not editable by this user) are skipped and reported. */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $this->authorizePermission('media.manage');

        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer'],
        ]);

        $user = $request->user();

        // Only assets this user can see are ever considered, whatever ids were posted.
        $assets = MediaAsset::query()->visibleTo($user)->inLibrary()->whereIn('id', $data['ids'])->get();
        $counts = $this->usage->counts($assets->modelKeys());

        $deleted = 0;
        $inUse = [];
        $denied = 0;

        foreach ($assets as $asset) {
            if ($asset->isShared() && ! $this->canManageShared($user)) {
                $denied++;

                continue;
            }

            if (($counts[$asset->id] ?? 0) > 0) {
                $inUse[] = $this->name($asset);

                continue;
            }

            $this->audit->record('media.deleted', "Media file \"{$this->name($asset)}\" deleted", $asset, $asset->agency_id);
            $this->library->delete($asset);
            $deleted++;
        }

        $message = "$deleted ".Str::plural('file', $deleted).' deleted.';

        if ($inUse !== []) {
            $message .= ' '.count($inUse).' in use and kept: '.implode(', ', array_slice($inUse, 0, 5)).(count($inUse) > 5 ? '…' : '').'.';
        }

        if ($denied > 0) {
            $message .= " $denied shared ".Str::plural('file', $denied).' skipped (read-only for you).';
        }

        return back()->with($inUse === [] && $denied === 0 ? 'success' : ($deleted > 0 ? 'info' : 'error'), $message);
    }

    // --- Authorisation -----------------------------------------------------------------------

    /** Same rule as the upload endpoint: the shared library belongs to Super Admins and catalogue managers. */
    private function canManageShared(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('catalog.manage');
    }

    private function authorizeView(User $user, MediaAsset $asset): void
    {
        $this->authorizePermission('media.manage');

        // Another agency's file does not exist as far as this user is concerned.
        abort_if($asset->folder === MediaAsset::WIZARD_FOLDER, 404);
        abort_if($asset->agency_id !== null && ! $user->canAccessAgency((int) $asset->agency_id), 404);
    }

    private function authorizeEdit(User $user, MediaAsset $asset): void
    {
        $this->authorizeView($user, $asset);

        abort_if($asset->isShared() && ! $this->canManageShared($user), 403, 'Shared library files can only be changed by catalogue managers.');
    }

    // --- Presentation ------------------------------------------------------------------------

    private function name(MediaAsset $asset): string
    {
        return (string) ($asset->title ?: $asset->original_name ?: $asset->filename);
    }

    /** @return array<string, mixed> */
    private function row(MediaAsset $asset, User $user, int $usageCount): array
    {
        $version = $asset->updated_at?->timestamp;

        return [
            'id' => $asset->id,
            'name' => $this->name($asset),
            'title' => $asset->title,
            'alt_text' => $asset->alt_text,
            'folder' => $asset->folder,
            'kind' => $asset->kind,
            'mime_type' => $asset->mime_type,
            'is_vector' => $asset->isVector(),
            'size' => (int) $asset->size,
            'width' => $asset->width,
            'height' => $asset->height,
            'url' => $asset->url(),
            'thumb' => $asset->isImage() ? $asset->thumbUrl().'?v='.$version : null,
            'agency' => $asset->agency_id !== null ? ['id' => $asset->agency_id, 'name' => $asset->agency?->name ?? 'Deleted agency'] : null,
            'is_shared' => $asset->isShared(),
            'usage_count' => $usageCount,
            'can_edit' => ! $asset->isShared() || $this->canManageShared($user),
            'created_at' => $asset->created_at?->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    private function detail(MediaAsset $asset, User $user): array
    {
        $asset->loadMissing(['agency:id,name', 'uploader:id,name']);

        $usage = $this->usage->details($asset);
        $disk = Storage::disk($asset->disk);
        $version = $asset->updated_at?->timestamp;

        return [
            ...$this->row($asset, $user, array_sum(array_column($this->usage->for($asset), 'count'))),
            'caption' => $asset->caption,
            'credit' => $asset->credit,
            'tags' => $asset->tags ?? [],
            'original_name' => $asset->original_name,
            'source_url' => $asset->source_url,
            'uploaded_by' => $asset->uploader?->name,
            'updated_at' => $asset->updated_at?->toIso8601String(),
            'preview' => $asset->url().'?v='.$version,
            'is_croppable' => $asset->isImage() && ! $asset->isVector(),
            'variants' => collect($asset->variants ?? [])->sortKeys()
                ->map(fn (string $path, int|string $width) => ['width' => (int) $width, 'url' => $disk->url($path)])->values()->all(),
            // Raster images get WebP variants from a queued job; until it has run the original is served.
            'variants_pending' => $asset->isImage() && ! $asset->isVector() && empty($asset->variants),
            'usage' => $usage,
        ];
    }

    /** Sites cache rendered data per content version; bump it wherever this file can appear. */
    private function touchSites(MediaAsset $asset): void
    {
        if ($asset->agency_id !== null) {
            $asset->agency?->touchContent();

            return;
        }

        if ($this->usage->isInUse($asset)) {
            DB::table('agencies')->increment('content_version');
        }
    }
}
