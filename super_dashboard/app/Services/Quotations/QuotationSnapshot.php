<?php

namespace App\Services\Quotations;

use App\Models\Agency;
use App\Models\TravelPackage;
use App\Site\ResolvedPackage;
use App\Site\TenantCatalog;

/**
 * Freezes everything a quotation document needs that could change later: the agency's
 * identity, contact details and brand colours, the package as the agency sold it, and
 * the full price breakdown. Documents (preview, PDF, e-mail) are rendered from this
 * snapshot only, so a quotation that was issued never changes retroactively.
 */
final class QuotationSnapshot
{
    public const int VERSION = 1;

    /**
     * @return array<string, mixed>
     */
    public function build(Agency $agency, ?int $packageId, QuotationTotals $totals, string $currency): array
    {
        return [
            'schema' => self::VERSION,
            'captured_at' => now()->toIso8601String(),
            'agency' => $this->agency($agency),
            'package' => $packageId ? $this->package($agency, $packageId) : null,
            'calculation' => ['currency' => $currency, ...$totals->toArray()],
        ];
    }

    /** @return array<string, mixed> */
    public function agency(Agency $agency): array
    {
        // The theme is reloaded in full: callers often hold a partial select without default_tokens.
        $agency->load('theme')->loadMissing(['primaryDomain', 'branding.logo']);

        $logo = $agency->branding?->logo;

        return [
            'id' => $agency->getKey(),
            'name' => $agency->name,
            'tagline' => $agency->tagline,
            // Only what the agency actually provided – nothing is invented for the document.
            'email' => $agency->email ?: null,
            'phone' => $agency->phone ?: null,
            'whatsapp' => $agency->whatsapp ?: null,
            'address' => $agency->fullAddress(),
            'website' => $agency->primaryDomain?->host,
            'logo' => $logo ? [
                'media_id' => $logo->getKey(),
                'url' => $logo->url(),
                'disk' => $logo->disk,
                'path' => $logo->path,
                'mime_type' => $logo->mime_type,
            ] : null,
            'tokens' => $agency->tokens()->toArray(),
        ];
    }

    /** @return array<string, mixed>|null */
    private function package(Agency $agency, int $packageId): ?array
    {
        /** @var ResolvedPackage|null $resolved */
        $resolved = (new TenantCatalog($agency))->byIds([$packageId])->first();

        if ($resolved !== null) {
            return [
                'id' => $resolved->id(),
                'slug' => $resolved->slug(),
                'title' => $resolved->title(),
                'summary' => $resolved->shortDescription(),
                'duration' => $resolved->durationLabel(),
                'destination' => $resolved->destination()?->name,
                'list_price' => $resolved->price(),
                'currency' => $resolved->currency(),
            ];
        }

        // The agency no longer shows the package (hidden or unpublished): keep the master facts.
        $master = TravelPackage::query()->withTrashed()->with('destination:id,name')->find($packageId);

        return $master ? [
            'id' => $master->id,
            'slug' => $master->slug,
            'title' => $master->title,
            'summary' => $master->short_description,
            'duration' => $master->durationLabel(),
            'destination' => $master->destination?->name,
            'list_price' => $master->starting_price === null ? null : (float) $master->starting_price,
            'currency' => $master->currency,
        ] : null;
    }
}
