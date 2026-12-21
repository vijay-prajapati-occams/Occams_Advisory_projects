<?php

namespace App\Models;

use App\Enums\PackageStatus;
use App\Enums\PricingType;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A master (global) travel package. Agencies never copy it: they reference it through
 * AgencyPackage and may layer an AgencyPackageOverride on top.
 */
class TravelPackage extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    protected $fillable = [
        'destination_id', 'package_category_id', 'title', 'slug', 'city', 'duration_days', 'duration_nights',
        'short_description', 'description', 'highlights', 'starting_price', 'currency', 'pricing_type',
        'is_sample_pricing', 'is_featured', 'status', 'sort_order', 'cover_media_id', 'banner_media_id',
        'video_url', 'accommodation', 'transfers', 'visa_info', 'travel_notes', 'cancellation_policy', 'terms',
        'faqs', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => PackageStatus::class,
            'pricing_type' => PricingType::class,
            'highlights' => 'array',
            'accommodation' => 'array',
            'faqs' => 'array',
            'starting_price' => 'decimal:2',
            'is_sample_pricing' => 'boolean',
            'is_featured' => 'boolean',
            'content_updated_at' => 'datetime',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cover_media_id');
    }

    public function bannerMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'banner_media_id');
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(PackageItinerary::class)->orderBy('sort_order')->orderBy('day_number');
    }

    public function media(): HasMany
    {
        return $this->hasMany(PackageMedia::class)->orderBy('sort_order');
    }

    public function gallery(): HasMany
    {
        return $this->media()->where('role', 'gallery');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(PackageInclusion::class)->orderBy('sort_order');
    }

    public function exclusions(): HasMany
    {
        return $this->hasMany(PackageExclusion::class)->orderBy('sort_order');
    }

    public function related(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'package_related', 'travel_package_id', 'related_package_id')
            ->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function agencyPackages(): HasMany
    {
        return $this->hasMany(AgencyPackage::class);
    }

    /** Agency websites that sell this package (through their assignment row). */
    public function agencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class, 'agency_packages');
    }

    /** Dashboard search across title, slug and city. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_strtolower(trim($term))).'%';

        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw('lower(travel_packages.title) like ?', [$like])
                ->orWhereRaw('lower(travel_packages.slug) like ?', [$like])
                ->orWhereRaw("lower(coalesce(travel_packages.city, '')) like ?", [$like]);
        });
    }

    public function scopePublished(Builder $query): void
    {
        $query->where($this->qualifyColumn('status'), PackageStatus::Published);
    }

    public function durationLabel(): string
    {
        return sprintf(
            '%d %s / %d %s',
            $this->duration_days, $this->duration_days === 1 ? 'Day' : 'Days',
            $this->duration_nights, $this->duration_nights === 1 ? 'Night' : 'Nights',
        );
    }
}
