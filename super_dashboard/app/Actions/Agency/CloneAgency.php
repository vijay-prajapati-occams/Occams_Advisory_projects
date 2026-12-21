<?php

namespace App\Actions\Agency;

use App\Enums\AgencyStatus;
use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Enums\PageStatus;
use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;
use App\Services\AuditLogger;
use App\Services\Website\PackageAssigner;
use App\Services\Website\PagePublisher;
use App\Services\Website\SubdomainService;
use App\Tenancy\TenantContext;
use App\Themes\ThemeTokens;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Clone an agency website.
 *
 * Copied: theme, section arrangement and layout, navigation, footer structure, branding styles and
 * package assignments. Replaced with new input: company name, logo, colours, contact details,
 * About text and (optionally) destinations.
 *
 * Never copied: inquiries, leads, quotations, analytics, domains, preview tokens, or media files
 * that belong to the source agency (references to them are cleared so nothing private leaks).
 */
class CloneAgency
{
    public function __construct(
        private readonly SubdomainService $subdomains,
        private readonly PackageAssigner $packages,
        private readonly PagePublisher $publisher,
        private readonly SectionRegistry $sections,
        private readonly AuditLogger $audit,
        private readonly TenantContext $tenant,
    ) {}

    /**
     * @param  array<string, mixed>  $input  validated: name, slug?, tagline?, short_description?, about?, email?, phone?, whatsapp?,
     *                                       address?, city?, state?, country?, logo_media_id?, logo_light_media_id?, favicon_media_id?,
     *                                       tokens? (null = keep the source palette), destination_ids? (null = same destinations),
     *                                       copy_price_overrides (bool)
     */
    public function handle(Agency $source, array $input, ?int $userId = null): Agency
    {
        $clone = DB::transaction(fn () => $this->audit->withoutLogging(
            fn () => $this->tenant->withoutTenant(fn () => $this->duplicate($source, $input, $userId)),
        ));

        $this->audit->record('agency.cloned', "Website \"{$clone->name}\" cloned from \"{$source->name}\"", $clone, $clone, ['cloned_from' => ['from' => null, 'to' => $source->id]]);

        return $clone;
    }

    private function duplicate(Agency $source, array $input, ?int $userId): Agency
    {
        $source->load(['branding', 'settings', 'destinations']);
        $slug = $this->subdomains->unique(($input['slug'] ?? null) ?: $input['name']);

        // --- Identity: new tenant id, URL and business details -------------------------------------
        $clone = Agency::create([
            'uuid' => (string) Str::uuid(),
            'name' => $input['name'],
            'slug' => $slug,
            'status' => AgencyStatus::Draft,          // a clone always starts private
            'theme_id' => $source->theme_id,
            'tagline' => $input['tagline'] ?? null,
            'short_description' => $input['short_description'] ?? null,
            'about' => $input['about'] ?? null,
            'email' => $input['email'] ?? null,
            'phone' => $input['phone'] ?? null,
            'whatsapp' => $input['whatsapp'] ?? null,
            'address' => $input['address'] ?? null,
            'city' => $input['city'] ?? null,
            'state' => $input['state'] ?? null,
            'country' => $input['country'] ?? null,
            'social_links' => null,
            'business_hours' => null,
            'is_demo' => $source->is_demo,
            'preview_token' => Str::random(48),
            'cloned_from_id' => $source->id,
            'created_by' => $userId,
        ]);

        $clone->domains()->create([
            'host' => $this->subdomains->hostFor($slug),
            'type' => DomainType::Subdomain,
            'status' => DomainStatus::Active,
            'is_primary' => true,
            'verified_at' => now(),
            'ssl_status' => 'managed',
        ]);

        // --- Branding: structure copied, logo + colours replaced -----------------------------------
        $clone->branding()->create([
            'logo_media_id' => $this->claimLogo($input['logo_media_id'] ?? null, $clone),
            'logo_light_media_id' => $this->claimLogo($input['logo_light_media_id'] ?? null, $clone),
            'favicon_media_id' => $this->claimLogo($input['favicon_media_id'] ?? null, $clone),
            'tokens' => isset($input['tokens']) ? array_merge($source->tokens()->toArray(), ThemeTokens::sanitize($input['tokens'])) : $source->tokens()->toArray(),
            'fonts' => $source->branding?->fonts,
            'header_style' => $source->branding?->header_style ?? 'default',
            'footer_style' => $source->branding?->footer_style ?? 'default',
            'theme_options' => $source->branding?->theme_options,
        ]);

        // --- Destinations + packages --------------------------------------------------------------
        $sourceDestinationIds = $source->destinations->pluck('id')->all();
        $destinationIds = isset($input['destination_ids'])
            ? Destination::query()->where('is_active', true)->whereIn('id', $input['destination_ids'])->pluck('id')->all()
            : $sourceDestinationIds;
        $destinationIds = array_values(array_filter($input['destination_ids'] ?? $sourceDestinationIds, fn ($id) => in_array((int) $id, $destinationIds, true)));

        $clone->destinations()->sync(collect($destinationIds)->mapWithKeys(fn ($id, $i) => [(int) $id => ['is_primary' => $i === 0, 'sort_order' => $i]])->all());

        $this->copyPackages($source, $clone, $destinationIds, (bool) ($input['copy_price_overrides'] ?? false));

        // --- Settings: structure copied, SEO texts regenerated for the new business -----------------
        $names = Destination::query()->whereIn('id', $destinationIds)->pluck('name');
        $where = $names->isEmpty() ? 'your next destination' : $names->join(', ', ' & ');

        $clone->settings()->create([
            'currency' => $source->settings?->currency ?? 'USD',
            'locale' => $source->settings?->locale ?? 'en',
            'timezone' => $source->settings?->timezone ?? 'UTC',
            'seo_title' => Str::limit($clone->name.' — '.($clone->tagline ?: "Travel packages to $where"), 70, ''),
            'seo_title_suffix' => $clone->name,
            'seo_description' => Str::limit($clone->short_description ?: "Explore curated travel packages to $where with {$clone->name}.", 160, '…'),
            'robots' => $source->settings?->robots ?? 'index,follow',
            'package_indexing' => $source->settings?->package_indexing ?? 'customised_only',
            'show_whatsapp_button' => $source->settings?->show_whatsapp_button ?? true,
            'show_sample_price_label' => $source->settings?->show_sample_price_label ?? true,
            'lead_notification_emails' => $clone->email ? [$clone->email] : null,
        ]);

        // --- Pages, sections, navigation ------------------------------------------------------------
        $pageMap = $this->copyPages($source, $clone);
        $this->copyMenus($source, $clone, $pageMap);

        return $clone->load(['theme', 'branding', 'settings', 'primaryDomain', 'domains']);
    }

    private function copyPackages(Agency $source, Agency $clone, array $destinationIds, bool $copyPrices): void
    {
        $assignments = AgencyPackage::query()->withoutGlobalScopes()->where('agency_id', $source->id)
            ->with(['package:id,destination_id,status', 'override' => fn ($q) => $q->withoutGlobalScopes()])
            ->orderBy('sort_order')->get()
            // Keep only assignments that still make sense for the clone's destinations.
            ->filter(fn (AgencyPackage $a) => $a->package && in_array($a->package->destination_id, array_map('intval', $destinationIds), true));

        $selection = $assignments->map(fn (AgencyPackage $a) => [
            'id' => $a->travel_package_id,
            'featured' => $a->is_featured,
            'visible' => $a->is_visible,
            'collections' => $a->collections ?? [],
        ])->values()->all();

        // Destinations that are new for the clone get their suggested packages appended.
        $covered = $assignments->pluck('package.destination_id')->unique()->all();
        $missing = array_values(array_diff(array_map('intval', $destinationIds), $covered));
        $selection = [...$selection, ...$this->packages->suggestedSelection($missing)];

        $this->packages->sync($clone, $selection);

        if (! $copyPrices) {
            return;
        }

        $newAssignments = AgencyPackage::query()->withoutGlobalScopes()->where('agency_id', $clone->id)->get()->keyBy('travel_package_id');

        foreach ($assignments as $assignment) {
            $override = $assignment->override;
            $target = $newAssignments->get($assignment->travel_package_id);

            // Only commercial fields travel with a clone; copy written for the source business does not.
            if ($override && $target && ($override->price !== null || $override->promo_label !== null)) {
                AgencyPackageOverride::create([
                    'agency_package_id' => $target->id,
                    'agency_id' => $clone->id,
                    'price' => $override->price,
                    'currency' => $override->currency,
                    'promo_label' => $override->promo_label,
                ]);
            }
        }
    }

    /** @return array<int, int> source page id => clone page id */
    private function copyPages(Agency $source, Agency $clone): array
    {
        $map = [];

        $pages = WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $source->id)->whereNull('deleted_at')->orderBy('sort_order')->get();

        foreach ($pages as $page) {
            $copy = WebsitePage::create([
                'agency_id' => $clone->id,
                'type' => $page->type,
                'title' => $page->title,
                'slug' => $page->slug,
                'status' => PageStatus::Draft,
                'is_system' => $page->is_system,
                'requires_review' => $page->requires_review,
                'show_in_sitemap' => $page->show_in_sitemap,
                'seo_title' => $this->rebrand($page->seo_title, $source, $clone),
                'seo_description' => $this->rebrand($page->seo_description, $source, $clone),
                'seo_robots' => $page->seo_robots,
                'sort_order' => $page->sort_order,
            ]);

            $sections = PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->id)->orderBy('sort_order')->get();

            foreach ($sections as $section) {
                $this->publisher->createSection($copy, $section->type->value, $this->portableData($section, $source, $clone), $section->sort_order, [
                    'label' => $section->label,
                    'variant' => $section->variant,
                    'is_visible' => $section->is_visible,
                    'hide_on_mobile' => $section->hide_on_mobile,
                    'hide_on_desktop' => $section->hide_on_desktop,
                ]);
            }

            // Pages that were live on the source are published on the clone too (the site itself stays a draft).
            if ($page->status === PageStatus::Published && ! $page->requires_review) {
                $copy->setRelation('agency', $clone);
                $this->publisher->publish($copy);
            }

            $map[$page->id] = $copy->id;
        }

        return $map;
    }

    /**
     * Section data made safe for another tenant: the old company name is replaced, media that
     * belongs to the source agency is dropped, and package / destination picks the clone does
     * not have are removed.
     */
    private function portableData(PageSection $section, Agency $source, Agency $clone): array
    {
        $definition = $this->sections->get($section->type);
        $data = $section->data ?? [];

        $private = MediaAsset::query()->withoutGlobalScopes()->whereIn('id', $definition->mediaIds($data))
            ->where('agency_id', $source->id)->pluck('id')->all();

        $clonePackages = AgencyPackage::query()->withoutGlobalScopes()->where('agency_id', $clone->id)->pluck('travel_package_id')->all();
        $cloneDestinations = $clone->destinations()->pluck('destinations.id')->all();

        $walk = function (array $fields, array $values) use (&$walk, $private, $source, $clone, $clonePackages, $cloneDestinations): array {
            foreach ($fields as $field) {
                $key = $field['key'];

                if (! array_key_exists($key, $values)) {
                    continue;
                }

                $values[$key] = match ($field['type']) {
                    'image' => in_array((int) $values[$key], $private, true) ? null : $values[$key],
                    'text', 'textarea', 'richtext' => $this->rebrand($values[$key], $source, $clone),
                    'packages' => array_values(array_intersect((array) $values[$key], $clonePackages)),
                    'destinations' => array_values(array_intersect((array) $values[$key], $cloneDestinations)),
                    'destination' => in_array((int) $values[$key], $cloneDestinations, true) ? $values[$key] : null,
                    'repeater' => array_map(fn ($row) => is_array($row) ? $walk($field['fields'], $row) : $row, (array) $values[$key]),
                    default => $values[$key],
                };
            }

            return $values;
        };

        return $walk($definition->fields, $data);
    }

    /** @param array<int, int> $pageMap */
    private function copyMenus(Agency $source, Agency $clone, array $pageMap): void
    {
        $menus = NavigationMenu::query()->withoutGlobalScopes()->where('agency_id', $source->id)
            ->with(['items' => fn ($q) => $q->withoutGlobalScopes()->orderBy('sort_order')])->get();

        foreach ($menus as $menu) {
            $copy = NavigationMenu::create(['agency_id' => $clone->id, 'location' => $menu->location, 'name' => $menu->name]);
            $itemMap = [];

            // Parents first so children can point at their new parent.
            foreach ($menu->items->sortBy(fn (NavigationItem $item) => $item->parent_id === null ? 0 : 1) as $item) {
                $new = NavigationItem::create([
                    'agency_id' => $clone->id,
                    'navigation_menu_id' => $copy->id,
                    'parent_id' => $item->parent_id ? ($itemMap[$item->parent_id] ?? null) : null,
                    'label' => $this->rebrand($item->label, $source, $clone),
                    'type' => $item->type,
                    'website_page_id' => $item->website_page_id ? ($pageMap[$item->website_page_id] ?? null) : null,
                    'url' => $item->url,
                    'open_in_new_tab' => $item->open_in_new_tab,
                    'is_visible' => $item->is_visible,
                    'sort_order' => $item->sort_order,
                ]);
                $itemMap[$item->id] = $new->id;
            }
        }
    }

    private function rebrand(mixed $text, Agency $source, Agency $clone): mixed
    {
        return is_string($text) && $text !== '' ? str_replace($source->name, $clone->name, $text) : $text;
    }

    /** New logos must be shared assets or pending uploads – never a file owned by another agency. */
    private function claimLogo(?int $mediaId, Agency $clone): ?int
    {
        if (! $mediaId) {
            return null;
        }

        $asset = MediaAsset::query()->withoutGlobalScopes()->whereNull('agency_id')->find($mediaId);

        if ($asset === null) {
            return null;
        }

        if ($asset->folder === 'wizard-uploads') {
            $asset->forceFill(['agency_id' => $clone->id, 'folder' => 'branding'])->save();
        }

        return $asset->id;
    }
}
