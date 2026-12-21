<?php

namespace App\Site;

use App\Enums\SectionType;
use App\Models\Agency;
use App\Models\MediaAsset;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;
use Illuminate\Support\Collection;

/**
 * Turns a page's stored sections into RenderableSection objects.
 *
 * Public requests render the frozen published snapshot; preview mode renders the live draft rows.
 */
final class PageComposer
{
    public function __construct(private readonly SectionRegistry $registry) {}

    /** @return list<RenderableSection> */
    public function compose(Agency $agency, WebsitePage $page, TenantCatalog $catalog, bool $preview): array
    {
        $snapshots = $preview
            ? $page->sections()->withoutGlobalScopes()->get()->map->toSnapshot()->all()
            : ($page->published_sections ?? []);

        $snapshots = array_values(array_filter($snapshots, fn (array $s) => ($s['is_visible'] ?? true) && SectionType::tryFrom($s['type'] ?? '') !== null));

        $media = $this->loadMedia($agency, $snapshots);
        $sections = [];

        foreach ($snapshots as $index => $snapshot) {
            $type = SectionType::from($snapshot['type']);
            // Stored data is re-normalised against the current schema so old rows survive schema changes.
            $data = array_merge($this->registry->get($type)->defaults(), $snapshot['data'] ?? []);

            [$packages, $destinations] = $this->resolveCollections($type, $data, $catalog);
            $data = $this->enrich($type, $data, $agency, $catalog);

            if ($this->shouldSkip($type, $data, $agency, $packages, $destinations)) {
                continue;
            }

            $sections[] = new RenderableSection(
                type: $type->value,
                variant: $snapshot['variant'] ?? null,
                data: $data,
                domId: 'section-'.$type->value.'-'.($snapshot['id'] ?? $index),
                index: count($sections),
                hideOnMobile: (bool) ($snapshot['hide_on_mobile'] ?? false),
                hideOnDesktop: (bool) ($snapshot['hide_on_desktop'] ?? false),
                media: $media,
                packages: $packages,
                destinations: $destinations,
            );
        }

        return $sections;
    }

    /**
     * One query for every image used on the page. Only assets the agency may use are returned,
     * so a forged media id can never surface another agency's file.
     *
     * @return array<int, MediaAsset>
     */
    private function loadMedia(Agency $agency, array $snapshots): array
    {
        $ids = [];

        foreach ($snapshots as $snapshot) {
            $ids = [...$ids, ...$this->registry->get($snapshot['type'])->mediaIds($snapshot['data'] ?? [])];
        }

        if ($ids === []) {
            return [];
        }

        return MediaAsset::query()->withoutGlobalScopes()->whereNull('deleted_at')
            ->usableBy($agency->exists ? $agency : null)
            ->whereIn('id', array_unique($ids))
            ->get()->keyBy('id')->all();
    }

    /** @return array{0: Collection, 1: Collection} */
    private function resolveCollections(SectionType $type, array $data, TenantCatalog $catalog): array
    {
        $limit = max(1, (int) ($data['limit'] ?? 6));

        $packages = match ($type) {
            SectionType::TravelPackages => match ($data['source'] ?? 'featured') {
                'collection' => $catalog->collection((string) ($data['collection'] ?? 'popular'), $limit),
                'destination' => $catalog->forDestination((int) ($data['destination_id'] ?? 0), $limit),
                'manual' => $catalog->byIds($data['package_ids'] ?? [])->take($limit)->values(),
                'all' => $catalog->packages()->take($limit)->values(),
                default => $catalog->featured($limit),
            },
            SectionType::SpecialOffers => $catalog->offers($limit),
            default => collect(),
        };

        $destinations = match ($type) {
            SectionType::FeaturedDestinations => ($data['source'] ?? 'auto') === 'manual'
                ? collect($data['destination_ids'] ?? [])
                    ->map(fn (int $id) => $catalog->destinations()->firstWhere('id', $id))->filter()->take($limit)->values()
                : $catalog->destinations()->take($limit)->values(),
            SectionType::DestinationSearch, SectionType::ContactForm => $catalog->destinations(),
            default => collect(),
        };

        return [$packages, $destinations];
    }

    private function enrich(SectionType $type, array $data, Agency $agency, TenantCatalog $catalog): array
    {
        if ($type === SectionType::Statistics) {
            $tokens = [
                '{packages}' => (string) $catalog->packages()->count(),
                '{destinations}' => (string) $catalog->destinations()->count(),
                '{itinerary_days}' => (string) $catalog->packages()->sum(fn (ResolvedPackage $p) => $p->days()),
            ];

            $data['items'] = array_values(array_filter(array_map(function (array $item) use ($tokens): array {
                $item['value'] = strtr((string) ($item['value'] ?? ''), $tokens);

                return $item;
            }, $data['items'] ?? []), fn (array $item) => $item['value'] !== '' && $item['value'] !== '0'));
        }

        if ($type === SectionType::AboutUs && blank(strip_tags((string) ($data['body'] ?? '')))) {
            // Fall back to the agency profile so the section is never empty or invented.
            $source = $agency->about ?: $agency->short_description;
            $data['body'] = collect(preg_split('/\R{2,}/', (string) $source))
                ->map(fn (string $p) => trim($p))->filter()
                ->map(fn (string $p) => '<p>'.nl2br(e($p), false).'</p>')->implode('');
        }

        return $data;
    }

    /** Sections with nothing truthful to show are left out rather than padded with placeholder content. */
    private function shouldSkip(SectionType $type, array $data, Agency $agency, Collection $packages, Collection $destinations): bool
    {
        return match ($type) {
            SectionType::Testimonials => collect($data['items'] ?? [])->filter(fn ($i) => filled($i['quote'] ?? null))->isEmpty(),
            SectionType::WhatsappCta => $agency->whatsappLink() === null,
            SectionType::TravelPackages, SectionType::SpecialOffers => $packages->isEmpty(),
            SectionType::FeaturedDestinations => $destinations->isEmpty(),
            SectionType::ImageGallery => collect($data['images'] ?? [])->filter(fn ($i) => ! empty($i['image']))->isEmpty(),
            SectionType::VideoGallery => collect($data['videos'] ?? [])->filter(fn ($i) => filled($i['url'] ?? null))->isEmpty(),
            SectionType::Faqs, SectionType::Statistics, SectionType::Services, SectionType::WhyChooseUs => empty($data['items']),
            SectionType::HeroSlider => empty($data['slides']),
            SectionType::RichText => blank(strip_tags((string) ($data['body'] ?? ''))) && blank($data['heading'] ?? null),
            SectionType::AboutUs => blank(strip_tags((string) ($data['body'] ?? ''))),
            default => false,
        };
    }
}
