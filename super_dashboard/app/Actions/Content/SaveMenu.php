<?php

namespace App\Actions\Content;

use App\Enums\MenuLocation;
use App\Models\Agency;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

/**
 * Replaces one navigation menu (header / footer / legal) with the submitted list, atomically:
 * visitors see either the old menu or the complete new one, never a half-saved mix.
 */
class SaveMenu
{
    public const int MAX_ITEMS = 20;

    public function __construct(private readonly AuditLogger $audit) {}

    /**
     * @param  list<array{label: string, type: string, website_page_id?: ?int, url?: ?string, open_in_new_tab?: bool, is_visible?: bool}>  $items  validated, in display order
     */
    public function handle(Agency $agency, MenuLocation $location, array $items): NavigationMenu
    {
        $menu = DB::transaction(function () use ($agency, $location, $items): NavigationMenu {
            $menu = NavigationMenu::forLocation($agency, $location);

            NavigationItem::query()->withoutGlobalScopes()->where('navigation_menu_id', $menu->getKey())->delete();

            foreach (array_values($items) as $order => $item) {
                $type = $item['type'];

                NavigationItem::create([
                    'agency_id' => $agency->getKey(),
                    'navigation_menu_id' => $menu->getKey(),
                    'label' => trim(preg_replace('/\s+/u', ' ', strip_tags((string) $item['label']))),
                    'type' => $type,
                    // Only the target that matches the type is kept.
                    'website_page_id' => $type === 'page' ? (int) $item['website_page_id'] : null,
                    'url' => $type === 'url' ? trim((string) $item['url']) : null,
                    'open_in_new_tab' => (bool) ($item['open_in_new_tab'] ?? false),
                    'is_visible' => (bool) ($item['is_visible'] ?? true),
                    'sort_order' => $order,
                ]);
            }

            $menu->touch();

            return $menu;
        });

        $agency->touchContent();
        $this->audit->record('menu.updated', "{$location->label()} menu was updated (".count($items).' links)', $menu, $agency);

        return $menu;
    }
}
