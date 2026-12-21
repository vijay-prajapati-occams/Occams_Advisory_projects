<?php

namespace App\Http\Controllers\Admin\Content;

use App\Actions\Content\PageManager;
use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Content\StorePageRequest;
use App\Http\Requests\Admin\Content\UpdatePageRequest;
use App\Models\Agency;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use App\Services\Website\PagePublisher;
use App\Support\Admin\AgencyPresenter;
use App\Support\Admin\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Website Page Manager: the agency's pages, their settings and their publication state. */
class PageController extends AdminController
{
    public function index(Request $request, Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'content.manage');

        // "Last edited" covers draft section edits too, not just changes to the page record.
        $edited = PageSection::query()->withoutGlobalScopes()
            ->selectRaw('greatest(max(page_sections.updated_at), website_pages.updated_at)')
            ->whereColumn('page_sections.website_page_id', 'website_pages.id');

        $query = $agency->pages()->getQuery()
            ->with('ogMedia')
            ->select('website_pages.*')
            ->selectSub($edited, 'edited_at')
            ->withCount('sections')
            ->search($request->query('search'))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->when($request->query('state') === 'changes', fn ($q) => $q->where('has_unpublished_changes', true)->where('status', PageStatus::Published))
            ->when($request->query('state') === 'review', fn ($q) => $q->where('requires_review', true));

        $pages = TableQuery::for($query, $request)
            ->sortable(['title', 'slug', 'type', 'status', 'edited_at', 'sort_order'], default: 'sort_order')
            ->paginate(25)
            ->through(fn (WebsitePage $page) => [
                ...ContentPresenter::page($agency, $page),
                'sections_count' => $page->sections_count,
                'edited_at' => $page->edited_at ? \Illuminate\Support\Carbon::parse($page->edited_at)->toIso8601String() : $page->updated_at?->toIso8601String(),
            ]);

        $all = $agency->pages()->get(['id', 'status', 'requires_review', 'has_unpublished_changes']);

        return Inertia::render('Pages/Index', [
            'agency' => AgencyPresenter::summary($agency),
            'pages' => $pages,
            'filters' => TableQuery::filters($request, ['search', 'status', 'type', 'state']),
            'types' => PageType::options(),
            'statuses' => PageStatus::options(),
            'counts' => [
                'total' => $all->count(),
                'published' => $all->where('status', PageStatus::Published)->count(),
                'draft' => $all->where('status', PageStatus::Draft)->count(),
                'changes' => $all->where('status', PageStatus::Published)->where('has_unpublished_changes', true)->count(),
                'review' => $all->where('requires_review', true)->count(),
            ],
            'reservedSlugs' => PageManager::RESERVED_SLUGS,
            'takenSlugs' => $agency->pages()->pluck('slug')->filter()->values(),
            'robotsOptions' => collect(\App\Models\AgencySettings::ROBOTS_OPTIONS)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values(),
        ]);
    }

    /** New custom page (always a draft) – the editor lands in the builder to add content. */
    public function store(StorePageRequest $request, Agency $agency, PageManager $pages): RedirectResponse
    {
        $page = $pages->create($agency, $request->validated('title'), $request->validated('slug'));

        return redirect()->route('admin.agencies.pages.builder', [$agency, $page])
            ->with('success', "\"{$page->title}\" was created as a draft. Add its content, then publish it.");
    }

    /** Page settings. Unlike sections they are not drafted: a published page changes immediately. */
    public function update(UpdatePageRequest $request, Agency $agency, WebsitePage $page): RedirectResponse
    {
        abort_unless($page->agency_id === $agency->id, 404);

        $page->update($request->settings());
        $agency->touchContent();

        return back()->with('success', 'Page settings saved.');
    }

    public function publish(Agency $agency, WebsitePage $page, PagePublisher $publisher, AuditLogger $audit): RedirectResponse
    {
        $this->guard($agency, $page);

        $page->setRelation('agency', $agency);
        $publisher->publish($page); // snapshots the draft + bumps the agency's content version
        $audit->record('page.published', "Page \"{$page->title}\" was published", $page, $agency);

        return back()->with('success', $agency->isPublished()
            ? "\"{$page->title}\" is published. Visitors now see this version."
            : "\"{$page->title}\" is published. It goes live together with the website.");
    }

    public function unpublish(Agency $agency, WebsitePage $page, PagePublisher $publisher, AuditLogger $audit): RedirectResponse
    {
        $this->guard($agency, $page);

        if ($page->isHome() && $agency->isPublished()) {
            return back()->with('error', 'The homepage cannot be unpublished while the website is live. Unpublish the website first.');
        }

        if ($page->isPublished()) {
            $page->setRelation('agency', $agency);
            $publisher->unpublish($page);
            $audit->record('page.unpublished', "Page \"{$page->title}\" was unpublished", $page, $agency);
        }

        return back()->with('success', "\"{$page->title}\" is now a draft. Menu links to it are hidden on the website.");
    }

    /** Throw away draft edits and restore the sections exactly as last published. */
    public function discard(Agency $agency, WebsitePage $page, PagePublisher $publisher, AuditLogger $audit): RedirectResponse
    {
        $this->guard($agency, $page);

        if (! $page->hasPublishedSnapshot()) {
            return back()->with('error', 'This page has never been published, so there is no published version to go back to.');
        }

        $publisher->discardDraft($page);
        $audit->record('page.draft_discarded', "Draft changes to \"{$page->title}\" were discarded", $page, $agency);

        return back()->with('success', 'Draft changes discarded. The page matches its published version again.');
    }

    public function duplicate(Agency $agency, WebsitePage $page, PageManager $pages): RedirectResponse
    {
        $this->guard($agency, $page);

        $copy = $pages->duplicate($agency, $page);

        return back()->with('success', "\"{$copy->title}\" was created as a draft at {$copy->path()}.");
    }

    public function destroy(Agency $agency, WebsitePage $page, PageManager $pages): RedirectResponse
    {
        $this->guard($agency, $page);

        if (! $page->isDeletable()) {
            return back()->with('error', 'System pages are part of every website and cannot be deleted. Unpublish the page instead.');
        }

        $pages->delete($agency, $page);

        return redirect()->route('admin.agencies.pages.index', $agency)->with('success', "\"{$page->title}\" was deleted.");
    }

    private function guard(Agency $agency, WebsitePage $page): void
    {
        $this->authorizeAgency($agency, 'content.manage');
        abort_unless($page->agency_id === $agency->id, 404);
    }
}
