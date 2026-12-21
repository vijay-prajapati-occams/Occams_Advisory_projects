<?php

namespace App\Http\Controllers\Admin\Content;

use App\Actions\Content\SaveMenu;
use App\Enums\MenuLocation;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Content\UpdateMenuRequest;
use App\Models\Agency;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\WebsitePage;
use App\Support\Admin\AgencyPresenter;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** Header, footer and legal navigation of one agency website. */
class MenuController extends AdminController
{
    private const array DESCRIPTIONS = [
        'header' => 'Main navigation at the top of every page. Keep it short — five or six links read best.',
        'footer' => 'Quick links in the footer of every page.',
        'legal' => 'Small print links at the very bottom: privacy, terms and cancellation policies.',
    ];

    public function index(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'content.manage');

        $menus = NavigationMenu::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->id)
            ->with(['items' => fn ($q) => $q->withoutGlobalScopes()->orderBy('sort_order')->orderBy('id')])
            ->get()->keyBy(fn (NavigationMenu $menu) => $menu->location->value);

        return Inertia::render('Menus/Index', [
            'agency' => AgencyPresenter::summary($agency),
            // All three locations are always editable, even if a menu has not been created yet.
            'menus' => collect(MenuLocation::cases())->map(fn (MenuLocation $location) => [
                'location' => $location->value,
                'label' => $location->label(),
                'description' => self::DESCRIPTIONS[$location->value],
                'updated_at' => $menus->get($location->value)?->updated_at?->toIso8601String(),
                'items' => ($menus->get($location->value)?->items ?? collect())->map(fn (NavigationItem $item) => [
                    'id' => $item->id,
                    'label' => $item->label,
                    'type' => in_array($item->type, NavigationItem::TYPES, true) ? $item->type : 'page',
                    'website_page_id' => $item->website_page_id,
                    'url' => $item->url,
                    'open_in_new_tab' => $item->open_in_new_tab,
                    'is_visible' => $item->is_visible,
                ])->values(),
            ]),
            'pages' => $agency->pages()->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (WebsitePage $page) => [
                    'id' => $page->id,
                    'title' => $page->title,
                    'path' => $page->path(),
                    'type' => $page->type->value,
                    'status' => $page->status->value,
                ]),
            'limits' => ['items' => SaveMenu::MAX_ITEMS],
        ]);
    }

    public function update(UpdateMenuRequest $request, Agency $agency, MenuLocation $location, SaveMenu $save): RedirectResponse
    {
        $save->handle($agency, $location, $request->items());

        return back()->with('success', "{$location->label()} menu saved.");
    }
}
