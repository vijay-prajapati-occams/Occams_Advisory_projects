<?php

namespace App\Models;

use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsitePage extends Model
{
    use BelongsToAgency, SoftDeletes;

    protected $fillable = [
        'agency_id', 'type', 'title', 'slug', 'status', 'is_system', 'requires_review', 'show_in_sitemap',
        'seo_title', 'seo_description', 'seo_robots', 'og_media_id', 'published_sections',
        'has_unpublished_changes', 'published_at', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'type' => PageType::class,
            'status' => PageStatus::class,
            'is_system' => 'boolean',
            'requires_review' => 'boolean',
            'show_in_sitemap' => 'boolean',
            'published_sections' => 'array',
            'has_unpublished_changes' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /** Editable draft sections. */
    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function ogMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'og_media_id');
    }

    public function isPublished(): bool
    {
        return $this->status === PageStatus::Published;
    }

    public function isHome(): bool
    {
        return $this->type === PageType::Home;
    }

    /** Path relative to the site root ("/" for the homepage). */
    public function path(): string
    {
        return $this->slug === '' ? '/' : '/'.$this->slug;
    }

    /** Dashboard search on title and slug. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_strtolower(trim($term))).'%';

        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw('lower('.$this->qualifyColumn('title').') like ?', [$like])
                ->orWhereRaw('lower('.$this->qualifyColumn('slug').') like ?', [$like]);
        });
    }

    /** Menu items that link to this page. */
    public function navigationItems(): HasMany
    {
        return $this->hasMany(NavigationItem::class);
    }

    /** True once the page has a published snapshot the draft can be reset to. */
    public function hasPublishedSnapshot(): bool
    {
        return $this->published_sections !== null && $this->published_at !== null;
    }

    /** "Discard draft" is only meaningful when there are draft edits AND something to go back to. */
    public function canDiscardDraft(): bool
    {
        return $this->has_unpublished_changes && $this->hasPublishedSnapshot();
    }

    /** Generated (system) pages are part of every website and can never be deleted or re-slugged. */
    public function isDeletable(): bool
    {
        return ! $this->is_system;
    }
}
