<?php

namespace App\Site;

use App\Enums\AgencyStatus;
use App\Models\WebsitePage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Builds per-page metadata.
 *
 * Duplicate-content strategy: many agencies resell the same master packages, so by default a
 * package page is only indexable when the agency has written its own description / SEO copy
 * (agency_settings.package_indexing = customised_only). Demo, preview and unpublished sites are
 * always noindex. Each agency page is canonical to its own primary domain.
 */
final class SeoBuilder
{
    public function __construct(private readonly SiteContext $site) {}

    public function forPage(WebsitePage $page): Seo
    {
        $agency = $this->site->agency;
        $settings = $this->site->settings;

        $title = $page->seo_title ?: ($page->isHome()
            ? ($settings?->seo_title ?: trim($agency->name.($agency->tagline ? ' — '.$agency->tagline : '')))
            : $page->title);

        $seo = new Seo(
            title: $this->withSuffix($title, $page->isHome() && ! $page->seo_title && ! $settings?->seo_title),
            description: $this->clip($page->seo_description ?: ($settings?->seo_description ?: $agency->short_description)),
            canonical: $this->site->url->canonical($page->path()),
            robots: $this->robots($page->seo_robots ?: ($page->type->value === 'thank_you' ? 'noindex,follow' : null)),
            image: ($page->ogMedia ?? $settings?->ogMedia)?->variantUrl(1200),
        );

        if ($page->isHome()) {
            $seo->jsonLd[] = $this->organization();
        }

        return $seo;
    }

    /** @param array<string, mixed> $filters */
    public function forPackageListing(?WebsitePage $page, array $filters, LengthAwarePaginator $paginator): Seo
    {
        $filtered = collect($filters)->except('sort')->filter(fn ($v) => filled($v))->isNotEmpty();
        $pageNumber = $paginator->currentPage();

        return new Seo(
            title: $this->withSuffix(($page?->seo_title ?: ($page?->title ?: 'Travel packages')).($pageNumber > 1 ? " – Page $pageNumber" : '')),
            description: $this->clip($page?->seo_description ?: 'Browse '.$this->site->agency->name.' travel packages by destination, duration and budget.'),
            canonical: $this->site->url->canonical('/packages'.($pageNumber > 1 ? '?page='.$pageNumber : '')),
            // Filtered views are infinite combinations of the same cards: crawlable, not indexable.
            robots: $this->robots($filtered ? 'noindex,follow' : $page?->seo_robots),
        );
    }

    public function forPackage(ResolvedPackage $package): Seo
    {
        $policy = $this->site->settings?->package_indexing ?? 'customised_only';

        $indexable = match ($policy) {
            'all' => true,
            'none' => false,
            default => $package->hasUniqueContent(),
        };

        $seo = new Seo(
            title: $this->withSuffix($package->seoTitle()),
            description: $this->clip($package->seoDescription()),
            canonical: $this->site->url->canonical('/packages/'.$package->slug()),
            robots: $this->robots($indexable ? null : 'noindex,follow'),
            image: $package->cover()?->variantUrl(1200),
            type: 'product',
        );

        $trip = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $package->title(),
            'description' => $this->clip($package->shortDescription() ?: $package->description(), 300),
            'url' => $seo->canonical,
            'image' => $seo->image,
            'touristType' => $package->category()?->name,
            'itinerary' => [
                '@type' => 'ItemList',
                'numberOfItems' => $package->master->itineraries->count(),
                'itemListElement' => $package->master->itineraries->values()->map(fn ($day, $i) => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => 'Day '.$day->day_number.': '.$day->title,
                ])->all(),
            ],
            'provider' => ['@type' => 'TravelAgency', 'name' => $this->site->agency->name, 'url' => $this->site->url->canonical('/')],
        ];

        // Sample prices are illustrative, so they are never published as a structured-data offer.
        if ($package->price() !== null && ! $package->isSamplePrice()) {
            $trip['offers'] = [
                '@type' => 'Offer',
                'price' => number_format($package->price(), 2, '.', ''),
                'priceCurrency' => $package->currency(),
                'url' => $seo->canonical,
            ];
        }

        $seo->jsonLd[] = $this->prune($trip);

        $faqs = collect($package->master->faqs ?? [])->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null));
        if ($faqs->isNotEmpty()) {
            $seo->jsonLd[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($f) => [
                    '@type' => 'Question', 'name' => $f['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
                ])->values()->all(),
            ];
        }

        $seo->jsonLd[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $this->site->url->canonical('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Packages', 'item' => $this->site->url->canonical('/packages')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $package->title(), 'item' => $seo->canonical],
            ],
        ];

        return $seo;
    }

    public function siteIsIndexable(): bool
    {
        $agency = $this->site->agency;

        return ! $this->site->isPreview && $agency->status === AgencyStatus::Published && ! $agency->is_demo;
    }

    private function robots(?string $pageLevel): string
    {
        if (! $this->siteIsIndexable()) {
            return 'noindex,nofollow';
        }

        return $pageLevel ?: ($this->site->settings?->robots ?: 'index,follow');
    }

    private function withSuffix(string $title, bool $skip = false): string
    {
        $suffix = $this->site->settings?->seo_title_suffix ?? $this->site->agency->name;

        if ($skip || blank($suffix) || str_contains($title, (string) $suffix)) {
            return $title;
        }

        return $title.' | '.$suffix;
    }

    private function clip(?string $text, int $limit = 160): ?string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        return $text === '' ? null : Str::limit($text, $limit, '…');
    }

    /** Only facts the agency actually provided are published as structured data. */
    private function organization(): array
    {
        $agency = $this->site->agency;

        return $this->prune([
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => $agency->name,
            'url' => $this->site->url->canonical('/'),
            'logo' => $this->site->logo()?->url(),
            'description' => $this->clip($agency->short_description, 300),
            'email' => $agency->email,
            'telephone' => $agency->phone,
            'address' => $agency->fullAddress() ? $this->prune([
                '@type' => 'PostalAddress',
                'streetAddress' => $agency->address,
                'addressLocality' => $agency->city,
                'addressRegion' => $agency->state,
                'addressCountry' => $agency->country,
            ]) : null,
            'sameAs' => array_values($this->site->socialLinks()) ?: null,
        ]);
    }

    private function prune(array $data): array
    {
        return array_filter($data, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }
}
