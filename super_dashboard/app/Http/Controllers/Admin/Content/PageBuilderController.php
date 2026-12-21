<?php

namespace App\Http\Controllers\Admin\Content;

use App\Enums\PageType;
use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;
use App\Support\Admin\AgencyPresenter;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The page builder screen: section list, schema-driven form and live draft preview.
 * The Homepage Builder is the same tool opened on the agency's homepage.
 */
class PageBuilderController extends AdminController
{
    public function home(Agency $agency, SectionRegistry $registry): Response|RedirectResponse
    {
        $this->authorizeAgency($agency, 'content.manage');

        $home = $agency->pages()->where('type', PageType::Home)->orderBy('id')->first();

        if ($home === null) {
            return redirect()->route('admin.agencies.pages.index', $agency)
                ->with('error', 'This website has no homepage yet.');
        }

        return $this->render($agency, $home, $registry);
    }

    public function show(Agency $agency, WebsitePage $page, SectionRegistry $registry): Response|RedirectResponse
    {
        $this->authorizeAgency($agency, 'content.manage');
        abort_unless($page->agency_id === $agency->id, 404);

        // One canonical address per page keeps the sidebar highlight and the back button predictable.
        if ($page->isHome()) {
            return redirect()->route('admin.agencies.builder.home', $agency);
        }

        return $this->render($agency, $page, $registry);
    }

    private function render(Agency $agency, WebsitePage $page, SectionRegistry $registry): Response
    {
        $page->load('ogMedia');

        $sections = PageSection::query()->withoutGlobalScopes()
            ->where('website_page_id', $page->id)->orderBy('sort_order')->orderBy('id')->get();

        return Inertia::render('Builder/Edit', [
            'agency' => AgencyPresenter::summary($agency),
            'page' => ContentPresenter::page($agency, $page),
            'sections' => $sections->map(fn (PageSection $section) => ContentPresenter::section($section, $registry))->values(),
            'definitions' => $registry->toFrontend(),
            'media' => (object) ContentPresenter::media($agency, $sections, $registry),
            'options' => [
                'packages' => ContentPresenter::packageOptions($agency),
                'destinations' => ContentPresenter::destinationOptions($agency),
            ],
            // Quick switcher between the agency's pages.
            'pages' => $agency->pages()->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (WebsitePage $other) => [
                    'id' => $other->id,
                    'title' => $other->title,
                    'path' => $other->path(),
                    'status' => $other->status->value,
                    'has_unpublished_changes' => $other->has_unpublished_changes,
                    'url' => ContentPresenter::builderUrl($agency, $other),
                ]),
            'limits' => ['sections' => \App\Actions\Content\SectionEditor::MAX_SECTIONS],
        ]);
    }
}
