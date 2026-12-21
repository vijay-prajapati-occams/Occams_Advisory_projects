<?php

namespace App\Models;

use App\Tenancy\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * A file in the central media library. agency_id NULL = shared with every agency.
 */
class MediaAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agency_id', 'disk', 'path', 'filename', 'original_name', 'mime_type', 'kind', 'size', 'width', 'height',
        'title', 'alt_text', 'caption', 'credit', 'source_url', 'folder', 'variants', 'tags', 'checksum', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return ['variants' => 'array', 'tags' => 'array', 'size' => 'integer', 'width' => 'integer', 'height' => 'integer'];
    }

    protected static function booted(): void
    {
        // On a tenant website an agency can read its own uploads plus the shared library – never another agency's files.
        static::addGlobalScope('tenant-media', function (Builder $builder): void {
            $context = app(TenantContext::class);

            if ($context->check()) {
                $builder->where(function (Builder $q) use ($context): void {
                    $q->whereNull('media_assets.agency_id')->orWhere('media_assets.agency_id', $context->id());
                });
            }
        });
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    /** Dashboard listing restricted to what the user may manage (shared assets are visible to everyone). */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if ($user->isSuperAdmin()) {
            return;
        }

        $query->where(function (Builder $q) use ($user): void {
            $q->whereNull('media_assets.agency_id')->orWhereIn('media_assets.agency_id', $user->accessibleAgencyIds());
        });
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /** Assets an agency may use: its own uploads plus the shared library. */
    public function scopeUsableBy(Builder $query, Agency|int|null $agency): void
    {
        $id = $agency instanceof Agency ? $agency->getKey() : $agency;

        $query->where(function (Builder $q) use ($id): void {
            $q->whereNull('agency_id');
            if ($id !== null) {
                $q->orWhere('agency_id', $id);
            }
        });
    }

    /** Holding folder for wizard uploads that have not been attached to a website yet (hidden from the library). */
    public const string WIZARD_FOLDER = 'wizard-uploads';

    /** Everything the Media Library screen lists: wizard holding files are excluded. */
    public function scopeInLibrary(Builder $query): void
    {
        $query->where('media_assets.folder', '!=', self::WIZARD_FOLDER);
    }

    /** Case-insensitive match on title, alt text, file name, folder and tags. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = \App\Support\Admin\TableQuery::like($term);

        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw("lower(coalesce(media_assets.title, '')) like ?", [$like])
                ->orWhereRaw("lower(coalesce(media_assets.alt_text, '')) like ?", [$like])
                ->orWhereRaw("lower(coalesce(media_assets.original_name, '')) like ?", [$like])
                ->orWhereRaw('lower(media_assets.folder) like ?', [$like])
                ->orWhereRaw("lower(coalesce(media_assets.tags::text, '')) like ?", [$like]);
        });
    }

    public function isShared(): bool
    {
        return $this->agency_id === null;
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }

    public function isVector(): bool
    {
        return $this->mime_type === 'image/svg+xml';
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /** URL of the smallest generated variant that is at least $width pixels wide. */
    public function variantUrl(int $width): string
    {
        $variants = collect($this->variants ?? [])->sortKeys();

        $match = $variants->first(fn (string $path, int|string $w) => (int) $w >= $width) ?? $variants->last();

        return $match ? Storage::disk($this->disk)->url($match) : $this->url();
    }

    public function thumbUrl(): string
    {
        return $this->variantUrl(480);
    }

    /** "…-480.webp 480w, …-960.webp 960w" for responsive <img>. Null when no variants exist. */
    public function srcset(): ?string
    {
        if (empty($this->variants)) {
            return null;
        }

        $disk = Storage::disk($this->disk);

        return collect($this->variants)->sortKeys()
            ->map(fn (string $path, int|string $w) => $disk->url($path).' '.$w.'w')
            ->implode(', ');
    }

    /** @return array<string, mixed> */
    public function toSummary(): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url(),
            'thumb' => $this->isImage() ? $this->thumbUrl() : null,
            'alt' => $this->alt_text,
            'name' => $this->title ?: $this->original_name ?: $this->filename,
            'kind' => $this->kind,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
