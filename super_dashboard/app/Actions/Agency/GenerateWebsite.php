<?php

namespace App\Actions\Agency;

use App\Enums\AgencyStatus;
use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Enums\MenuLocation;
use App\Enums\PageStatus;
use App\Models\Agency;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\Theme;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use App\Services\Website\DefaultContent;
use App\Services\Website\PackageAssigner;
use App\Services\Website\PagePublisher;
use App\Services\Website\SubdomainService;
use App\Tenancy\TenantContext;
use App\Themes\ThemeTokens;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * One-click website generation.
 *
 * Runs in a single transaction: either the complete website exists (tenant, subdomain, branding,
 * theme, destinations, packages, pages, navigation, SEO defaults) or nothing does. Passing an
 * idempotency key makes repeated submissions return the agency created the first time.
 */
class GenerateWebsite
{
    public function __construct(
        private readonly SubdomainService $subdomains,
        private readonly DefaultContent $content,
        private readonly PackageAssigner $packages,
        private readonly PagePublisher $publisher,
        private readonly PublishAgency $publish,
        private readonly AuditLogger $audit,
        private readonly TenantContext $tenant,
    ) {}

    public function handle(WebsiteBlueprint $blueprint): Agency
    {
        if ($existing = $this->findExisting($blueprint)) {
            return $existing;
        }

        try {
            $agency = DB::transaction(fn () => $this->audit->withoutLogging(fn () => $this->build($blueprint)));
        } catch (UniqueConstraintViolationException $e) {
            // A concurrent request with the same idempotency key won the race: return its result.
            if ($existing = $this->findExisting($blueprint)) {
                return $existing;
            }

            throw $e;
        }

        if (auth()->check()) {
            $this->audit->record('agency.generated', "Website generated for \"{$agency->name}\" ({$agency->primaryDomain?->host})", $agency, $agency);
        }

        return $agency;
    }

    /**
     * Build the website inside the caller's transaction WITHOUT committing side effects elsewhere.
     * Used by the wizard preview, which generates for real and then rolls back.
     */
    public function build(WebsiteBlueprint $blueprint): Agency
    {
        // A new tenant is being created: no other tenant's scope may apply to the rows written here.
        return $this->tenant->withoutTenant(fn () => $this->buildWebsite($blueprint));
    }

    private function buildWebsite(WebsiteBlueprint $blueprint): Agency
    {
        $theme = Theme::query()->where('is_active', true)->findOrFail($blueprint->themeId);
        $slug = $this->subdomains->unique($blueprint->slug ?: $blueprint->name);

        // 1–3. Tenant, unique slug.
        $agency = Agency::create([
            'uuid' => (string) Str::uuid(),
            'name' => $blueprint->name,
            'slug' => $slug,
            'status' => AgencyStatus::Draft,
            'theme_id' => $theme->id,
            'tagline' => $blueprint->tagline,
            'short_description' => $blueprint->shortDescription,
            'about' => $blueprint->about,
            'email' => $blueprint->email,
            'phone' => $blueprint->phone,
            'whatsapp' => $blueprint->whatsapp,
            'address' => $blueprint->address,
            'city' => $blueprint->city,
            'state' => $blueprint->state,
            'country' => $blueprint->country,
            'social_links' => $blueprint->socialLinks ?: null,
            'business_hours' => $blueprint->businessHours ?: null,
            'is_demo' => $blueprint->isDemo,
            'preview_token' => Str::random(48),
            'idempotency_key' => $blueprint->idempotencyKey,
            'created_by' => $blueprint->createdBy,
        ]);

        // 4. Reserve the managed subdomain (unique index on host is the final arbiter).
        $agency->domains()->create([
            'host' => $this->subdomains->hostFor($slug),
            'type' => DomainType::Subdomain,
            'status' => DomainStatus::Active,
            'is_primary' => true,
            'verified_at' => now(),
            'ssl_status' => 'managed',
        ]);

        // 5–6. Branding + theme tokens (validated: only known keys with hex values survive).
        $agency->branding()->create([
            'logo_media_id' => $this->claimMedia($blueprint->logoMediaId, $agency),
            'logo_light_media_id' => $this->claimMedia($blueprint->logoLightMediaId, $agency),
            'favicon_media_id' => $this->claimMedia($blueprint->faviconMediaId, $agency),
            'tokens' => array_merge(ThemeTokens::sanitize($theme->default_tokens ?? []), ThemeTokens::sanitize($blueprint->tokens)),
        ]);

        // 7. Destinations (first = primary).
        $destinationIds = Destination::query()->where('is_active', true)->whereIn('id', $blueprint->destinationIds)->pluck('id')->all();
        $orderedIds = array_values(array_filter($blueprint->destinationIds, fn (int $id) => in_array($id, $destinationIds, true)));

        $agency->destinations()->sync(collect($orderedIds)->mapWithKeys(fn (int $id, int $i) => [
            $id => ['is_primary' => $i === 0, 'sort_order' => $i],
        ])->all());

        $destinations = Destination::query()->with(['country', 'heroMedia', 'cardMedia'])->whereIn('id', $orderedIds)->get()
            ->sortBy(fn (Destination $d) => array_search($d->id, $orderedIds, true))->values();

        // 8. Packages.
        $this->packages->sync($agency, $blueprint->packages ?? $this->packages->suggestedSelection($orderedIds));

        // 12. SEO defaults + settings.
        $where = $this->content->placeNames($destinations);
        $agency->settings()->create([
            'seo_title' => Str::limit($agency->name.' — '.($agency->tagline ?: "Travel packages to $where"), 70, ''),
            'seo_title_suffix' => $agency->name,
            'seo_description' => Str::limit($agency->short_description ?: "Explore curated travel packages to $where with {$agency->name}. Compare itineraries and request a tailored quotation.", 160, '…'),
            'robots' => 'index,follow',
            'package_indexing' => 'customised_only',
            'lead_notification_emails' => $agency->email ? [$agency->email] : null,
        ]);

        // 9–11. Pages, sections, header and footer navigation.
        $pages = $this->createPages($agency, $destinations);
        $this->createMenus($agency, $pages);

        // 13–15. Draft is ready for preview; publish only when asked and only if routing is valid.
        $agency->load(['theme', 'branding', 'settings', 'primaryDomain', 'domains']);

        if ($blueprint->publish) {
            $this->publish->handle($agency);
        }

        return $agency;
    }

    private function findExisting(WebsiteBlueprint $blueprint): ?Agency
    {
        if ($blueprint->idempotencyKey === null) {
            return null;
        }

        return Agency::query()->where('idempotency_key', $blueprint->idempotencyKey)
            ->with(['theme', 'branding', 'settings', 'primaryDomain', 'domains'])->first();
    }

    /** Wizard uploads live in the shared pool until generation hands them to the new agency. */
    private function claimMedia(?int $mediaId, Agency $agency): ?int
    {
        if ($mediaId === null) {
            return null;
        }

        $asset = MediaAsset::query()->withoutGlobalScopes()->find($mediaId);

        if ($asset === null || ($asset->agency_id !== null && $asset->agency_id !== $agency->id)) {
            return null; // never attach another agency's file
        }

        if ($asset->agency_id === null && $asset->folder === 'wizard-uploads') {
            $asset->forceFill(['agency_id' => $agency->id, 'folder' => 'branding'])->save();
        }

        return $asset->id;
    }

    /**
     * @param  Collection<int, Destination>  $destinations
     * @return Collection<string, WebsitePage> keyed by slug
     */
    private function createPages(Agency $agency, Collection $destinations): Collection
    {
        $galleryIds = DB::table('agency_packages')
            ->join('package_media', 'package_media.travel_package_id', '=', 'agency_packages.travel_package_id')
            ->where('agency_packages.agency_id', $agency->id)
            ->where('package_media.role', 'gallery')
            ->orderBy('package_media.sort_order')->orderBy('agency_packages.sort_order')
            ->limit(60)->pluck('package_media.media_asset_id')->unique()->take(14)->values();

        $gallery = MediaAsset::query()->withoutGlobalScopes()->whereIn('id', $galleryIds)->get()
            ->sortBy(fn (MediaAsset $a) => $galleryIds->search($a->id))->values();

        $pages = collect();

        foreach ($this->content->pages($agency, $destinations, $gallery) as $order => $definition) {
            $page = WebsitePage::create([
                'agency_id' => $agency->id,
                'type' => $definition['type'],
                'title' => $definition['title'],
                'slug' => $definition['slug'],
                'status' => PageStatus::Draft,
                'is_system' => true,
                'requires_review' => $definition['requires_review'],
                'show_in_sitemap' => $definition['show_in_sitemap'],
                'seo_title' => $definition['seo_title'] ?? null,
                'seo_description' => $definition['seo_description'] ?? null,
                'sort_order' => $order,
            ]);

            foreach ($definition['sections'] as $sectionOrder => $section) {
                $this->publisher->createSection($page, $section['type'], $section['data'], $sectionOrder);
            }

            if ($definition['publish']) {
                $page->setRelation('agency', $agency);
                $this->publisher->publish($page);
            } else {
                $page->forceFill(['requires_review' => true])->save();
            }

            $pages->put($definition['slug'], $page);
        }

        return $pages;
    }

    /** @param Collection<string, WebsitePage> $pages */
    private function createMenus(Agency $agency, Collection $pages): void
    {
        $structure = [
            [MenuLocation::Header, 'Main navigation', [['Home', ''], ['Packages', 'packages'], ['About', 'about'], ['Contact', 'contact']]],
            [MenuLocation::Footer, 'Footer links', [['Home', ''], ['Travel Packages', 'packages'], ['About Us', 'about'], ['Contact Us', 'contact']]],
            [MenuLocation::Legal, 'Legal links', [['Privacy Policy', 'privacy-policy'], ['Terms & Conditions', 'terms-and-conditions'], ['Cancellation Policy', 'cancellation-policy']]],
        ];

        foreach ($structure as [$location, $name, $items]) {
            $menu = $agency->menus()->create(['location' => $location, 'name' => $name]);

            foreach ($items as $order => [$label, $slug]) {
                $menu->items()->create([
                    'agency_id' => $agency->id,
                    'label' => $label,
                    'type' => $slug === 'packages' ? 'packages' : 'page',
                    'website_page_id' => $slug === 'packages' ? null : $pages->get($slug)?->id,
                    'sort_order' => $order,
                ]);
            }
        }
    }
}
