<?php

namespace App\Site;

use App\Enums\PageStatus;
use App\Models\Agency;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Tenancy\TenantContext;
use Illuminate\Http\Request;

/**
 * Boots the per-request site state for an agency: tenant context, URL generator, navigation.
 */
final class SiteContextFactory
{
    public function __construct(
        private readonly TenantContext $tenant,
        private readonly SiteUrl $url,
    ) {}

    /**
     * @param  string  $base  URL prefix the site is mounted under ("" on the agency's own host)
     */
    public function boot(Agency $agency, bool $preview = false, string $base = '', ?Request $request = null): SiteContext
    {
        $agency->loadMissing(['theme', 'branding.logo', 'branding.logoLight', 'branding.favicon', 'settings', 'primaryDomain']);

        $this->tenant->set($agency, $preview);
        $this->url->configure($agency, $base);

        $site = new SiteContext(
            agency: $agency,
            theme: $agency->theme,
            branding: $agency->branding,
            settings: $agency->settings,
            tokens: $agency->tokens(),
            url: $this->url,
            catalog: new TenantCatalog($agency),
            isPreview: $preview,
            menus: $this->menus($agency, $preview, $base, $request),
        );

        app()->instance(SiteContext::class, $site);
        view()->share('site', $site);

        return $site;
    }

    /** @return array<string, list<NavLink>> */
    private function menus(Agency $agency, bool $preview, string $base, ?Request $request): array
    {
        $currentPath = '/'.trim(substr('/'.trim((string) $request?->path(), '/'), strlen(rtrim($base, '/'))), '/');

        return NavigationMenu::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->with(['items' => fn ($q) => $q->withoutGlobalScopes()->where('is_visible', true), 'items.page' => fn ($q) => $q->withoutGlobalScopes()])
            ->get()
            ->mapWithKeys(function (NavigationMenu $menu) use ($preview, $currentPath): array {
                $links = $menu->items
                    ->whereNull('parent_id')
                    ->map(fn (NavigationItem $item) => $this->link($item, $menu->items, $preview, $currentPath))
                    ->filter()->values()->all();

                return [$menu->location->value => $links];
            })
            ->all();
    }

    private function link(NavigationItem $item, $all, bool $preview, string $currentPath): ?NavLink
    {
        $path = match ($item->type) {
            'packages' => '/packages',
            'url' => (string) $item->url,
            default => $item->page && ($preview || $item->page->status === PageStatus::Published) ? $item->page->path() : null,
        };

        if ($path === null || $path === '') {
            return null; // unpublished or deleted target: hide the link instead of serving a 404
        }

        $isInternal = str_starts_with($path, '/');
        $active = $isInternal && ($path === '/' ? $currentPath === '/' : str_starts_with($currentPath.'/', rtrim($path, '/').'/'));

        $children = $all->where('parent_id', $item->id)
            ->map(fn (NavigationItem $child) => $this->link($child, collect(), $preview, $currentPath))
            ->filter()->values()->all();

        return new NavLink($item->label, $this->url->to($path), (bool) $item->open_in_new_tab, $active, $children);
    }
}
