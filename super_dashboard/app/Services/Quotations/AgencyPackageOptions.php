<?php

namespace App\Services\Quotations;

use App\Models\Agency;
use App\Site\ResolvedPackage;
use App\Site\TenantCatalog;
use Illuminate\Support\Str;

/**
 * The packages ONE agency sells, as the quotation builder needs them. Everything is read through
 * TenantCatalog, so only packages assigned to (and visible on) that agency's website are offered,
 * with the agency's own title and price overrides applied.
 */
final class AgencyPackageOptions
{
    /** @return list<array<string, mixed>> */
    public function list(Agency $agency): array
    {
        return (new TenantCatalog($agency))->packages()
            ->map(fn (ResolvedPackage $package) => [
                'id' => $package->id(),
                'title' => $package->title(),
                'destination' => $package->destination()?->name,
                'duration' => $package->durationLabel(),
                'price' => $package->price(),
                'currency' => $package->currency(),
                'pricing_label' => $package->pricingLabel(),
            ])
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)->values()->all();
    }

    public function sells(Agency $agency, int $packageId): bool
    {
        return (new TenantCatalog($agency))->byIds([$packageId])->isNotEmpty();
    }

    /**
     * Form defaults for a quotation based on this package. Everything stays editable afterwards.
     *
     * @return array<string, mixed>|null null when the agency does not sell the package
     */
    public function prefill(Agency $agency, int $packageId): ?array
    {
        /** @var ResolvedPackage|null $package */
        $package = (new TenantCatalog($agency))->byIds([$packageId])->first();

        if ($package === null) {
            return null;
        }

        $master = $package->master->loadMissing('itineraries');

        $hotels = collect($master->accommodation ?? [])
            ->filter(fn ($hotel) => is_array($hotel) && filled($hotel['name'] ?? null))
            ->map(fn (array $hotel) => [
                'name' => Str::limit((string) $hotel['name'], 185, ''),
                'location' => filled($hotel['location'] ?? null) ? Str::limit((string) $hotel['location'], 115, '') : null,
                'nights' => is_numeric($hotel['nights'] ?? null) ? (int) $hotel['nights'] : null,
                'room_type' => filled($hotel['room_type'] ?? null) ? Str::limit((string) $hotel['room_type'], 115, '') : null,
            ])->values()->all();

        $activities = $master->itineraries
            ->flatMap(fn ($day) => $day->activities ?? [])
            ->filter(fn ($activity) => is_string($activity) && filled($activity))
            ->map(fn (string $activity) => Str::limit(trim($activity), 295, ''))
            ->unique()->take(30)->values();

        if ($activities->isEmpty()) {
            $activities = collect($package->highlights())->filter(fn ($h) => is_string($h) && filled($h))->take(30)->values();
        }

        return [
            'id' => $package->id(),
            'title' => $package->title(),
            'summary' => $package->shortDescription(),
            'destination' => $package->destination()?->name,
            'duration' => $package->durationLabel(),
            'nights' => $package->nights(),
            'days' => $package->days(),
            // The agency's effective price: its override when set, otherwise the master price.
            'adult_price' => $package->price(),
            'currency' => $package->currency(),
            'pricing_label' => $package->pricingLabel(),
            'is_sample_price' => $package->isSamplePrice(),
            'hotels' => $hotels,
            'activities' => $activities->all(),
            'transfers' => filled($master->transfers) ? [Str::limit(trim((string) $master->transfers), 990, '')] : [],
            'terms' => collect([$master->terms, $master->cancellation_policy])->filter()->map(fn ($text) => trim((string) $text))->implode("\n\n") ?: null,
        ];
    }
}
