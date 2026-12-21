<?php

namespace App\Models;

use App\Enums\DestinationType;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    protected $fillable = [
        'country_id', 'region_id', 'parent_id', 'name', 'slug', 'type', 'tagline', 'summary', 'description',
        'best_time', 'latitude', 'longitude', 'hero_media_id', 'card_media_id', 'is_active', 'is_featured',
        'sort_order', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'type' => DestinationType::class,
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** Destinations nested under this one (e.g. the areas of a city). */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function heroMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'hero_media_id');
    }

    public function cardMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'card_media_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(TravelPackage::class);
    }

    public function agencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class, 'agency_destinations')->withPivot(['is_primary', 'sort_order']);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** Dashboard search across name, slug, tagline and country name. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_strtolower(trim($term))).'%';

        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw('lower(destinations.name) like ?', [$like])
                ->orWhereRaw('lower(destinations.slug) like ?', [$like])
                ->orWhereRaw("lower(coalesce(destinations.tagline, '')) like ?", [$like])
                ->orWhereHas('country', fn (Builder $c) => $c->whereRaw('lower(countries.name) like ?', [$like]));
        });
    }

    /** "Dubai, United Arab Emirates" – or just the name when the destination is the country itself. */
    public function displayName(): string
    {
        $country = $this->country?->name;

        return ($country && $country !== $this->name) ? "{$this->name}, {$country}" : $this->name;
    }

    public function image(): ?MediaAsset
    {
        return $this->cardMedia ?? $this->heroMedia;
    }
}
