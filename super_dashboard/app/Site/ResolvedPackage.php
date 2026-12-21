<?php

namespace App\Site;

use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\PackageCategory;
use App\Models\TravelPackage;
use App\Support\Money;

/**
 * A master package as one agency sells it: master data with that agency's sparse
 * overrides layered on top. Templates and the dashboard both read packages through
 * this class, so inheritance rules live in exactly one place.
 */
final class ResolvedPackage
{
    public readonly TravelPackage $master;

    public readonly ?AgencyPackageOverride $override;

    public function __construct(public readonly AgencyPackage $assignment)
    {
        $this->master = $assignment->package;
        $this->override = $assignment->relationLoaded('override') ? $assignment->override : null;
    }

    public function id(): int
    {
        return $this->master->id;
    }

    public function slug(): string
    {
        return $this->master->slug;
    }

    public function title(): string
    {
        return $this->override?->title ?? $this->master->title;
    }

    public function shortDescription(): ?string
    {
        return $this->override?->short_description ?? $this->master->short_description;
    }

    public function description(): ?string
    {
        return $this->override?->description ?? $this->master->description;
    }

    public function price(): ?float
    {
        $price = $this->override?->price ?? $this->master->starting_price;

        return $price === null ? null : (float) $price;
    }

    public function currency(): string
    {
        return $this->override?->currency ?? $this->master->currency;
    }

    public function priceFormatted(): ?string
    {
        return $this->price() === null ? null : Money::format($this->price(), $this->currency());
    }

    public function pricingLabel(): string
    {
        return mb_strtolower($this->master->pricing_type->label());
    }

    /** True while the price shown is still the seeded sample price (not set by the agency). */
    public function isSamplePrice(): bool
    {
        return $this->master->is_sample_pricing && $this->override?->price === null;
    }

    public function cover(): ?MediaAsset
    {
        return $this->override?->coverMedia ?? $this->master->coverMedia;
    }

    public function banner(): ?MediaAsset
    {
        return $this->master->bannerMedia ?? $this->cover();
    }

    public function promoLabel(): ?string
    {
        return $this->override?->promo_label ?: null;
    }

    public function isFeatured(): bool
    {
        return (bool) $this->assignment->is_featured;
    }

    /** @return list<string> */
    public function collections(): array
    {
        return $this->assignment->collections ?? [];
    }

    public function destination(): ?Destination
    {
        return $this->master->destination;
    }

    public function category(): ?PackageCategory
    {
        return $this->master->category;
    }

    public function days(): int
    {
        return (int) $this->master->duration_days;
    }

    public function nights(): int
    {
        return (int) $this->master->duration_nights;
    }

    public function durationLabel(): string
    {
        return $this->master->durationLabel();
    }

    /** @return list<string> */
    public function highlights(): array
    {
        return $this->master->highlights ?? [];
    }

    public function seoTitle(): string
    {
        return $this->override?->seo_title ?: ($this->master->seo_title ?: $this->title());
    }

    public function seoDescription(): ?string
    {
        return $this->override?->seo_description ?: ($this->master->seo_description ?: $this->shortDescription());
    }

    public function isOverridden(string $field): bool
    {
        return $this->override !== null && $this->override->{$field} !== null;
    }

    /**
     * Whether this agency has written its own copy for the package. Pages that are 100% inherited
     * master content are duplicates across agencies and are kept out of search indexes by default.
     */
    public function hasUniqueContent(): bool
    {
        return $this->isOverridden('description') || $this->isOverridden('seo_description');
    }

    public function url(): string
    {
        return app(SiteUrl::class)->package($this->slug());
    }

    /** Compact shape for dashboard pickers and JSON responses. */
    public function toSummary(): array
    {
        return [
            'id' => $this->id(),
            'slug' => $this->slug(),
            'title' => $this->title(),
            'price' => $this->price(),
            'price_formatted' => $this->priceFormatted(),
            'currency' => $this->currency(),
            'duration' => $this->durationLabel(),
            'destination' => $this->destination()?->name,
            'cover' => $this->cover()?->thumbUrl(),
            'is_featured' => $this->isFeatured(),
            'promo_label' => $this->promoLabel(),
        ];
    }
}
