<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Content\UpdatePageRequest;
use App\Http\Requests\Admin\Content\UpdateSeoRequest;
use App\Models\Agency;
use App\Models\AgencySettings;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use App\Site\ResolvedPackage;
use App\Site\TenantCatalog;
use App\Support\Admin\AgencyPresenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** SEO Manager: site-wide search settings, the indexing policy and per-page titles / descriptions. */
class SeoController extends AdminController
{
    public function edit(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'seo.manage');

        $settings = $this->settings($agency)->load('ogMedia');
        $packages = (new TenantCatalog($agency))->packages();

        return Inertia::render('Seo/Edit', [
            'agency' => AgencyPresenter::summary($agency),
            'settings' => [
                'seo_title' => $settings->seo_title,
                // NULL = "use the agency name", "" = no suffix at all (see SeoBuilder::withSuffix).
                'use_title_suffix' => $settings->seo_title_suffix !== '',
                'seo_title_suffix' => $settings->seo_title_suffix,
                'seo_description' => $settings->seo_description,
                'og_media_id' => $settings->og_media_id,
                'robots' => $settings->robots ?: 'index,follow',
                'package_indexing' => in_array($settings->package_indexing, AgencySettings::PACKAGE_INDEXING, true) ? $settings->package_indexing : 'customised_only',
                'robots_txt_extra' => $settings->robots_txt_extra,
            ],
            'ogMedia' => $settings->ogMedia?->toSummary(),
            'site' => [
                'name' => $agency->name,
                'tagline' => $agency->tagline,
                'short_description' => $agency->short_description,
                'host' => $agency->primaryDomain?->host,
                'is_demo' => $agency->is_demo,
                'is_published' => $agency->isPublished(),
                // Mirrors SeoBuilder::siteIsIndexable(): demo and unpublished sites are always noindex.
                'indexable' => $agency->isPublished() && ! $agency->is_demo,
                'sitemap_url' => $agency->url('/sitemap.xml'),
                'robots_url' => $agency->url('/robots.txt'),
            ],
            'packages' => [
                'total' => $packages->count(),
                'customised' => $packages->filter(fn (ResolvedPackage $package) => $package->hasUniqueContent())->count(),
            ],
            'pages' => $agency->pages()->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (WebsitePage $page) => [
                    'id' => $page->id,
                    'title' => $page->title,
                    'path' => $page->path(),
                    'type' => $page->type->value,
                    'is_home' => $page->isHome(),
                    'status' => $page->status->value,
                    'show_in_sitemap' => $page->show_in_sitemap,
                    'seo_title' => $page->seo_title,
                    'seo_description' => $page->seo_description,
                    'seo_robots' => $page->seo_robots,
                ]),
            'robotsOptions' => collect(AgencySettings::ROBOTS_OPTIONS)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values(),
            'canEditPages' => request()->user()->can('agency', [$agency, 'content.manage']),
        ]);
    }

    public function update(UpdateSeoRequest $request, Agency $agency, AuditLogger $audit): RedirectResponse
    {
        $this->settings($agency)->update($request->settings());
        $agency->touchContent();
        $audit->record('seo.updated', "SEO settings of \"{$agency->name}\" were updated", $agency, $agency);

        return back()->with('success', 'SEO settings saved.');
    }

    /** Inline edit of one page's title / description / robots from the SEO table. */
    public function updatePage(Request $request, Agency $agency, WebsitePage $page): RedirectResponse
    {
        $this->authorizeAgency($agency, 'seo.manage');
        abort_unless($page->agency_id === $agency->id, 404);

        $data = $request->validate(UpdatePageRequest::seoRules($agency->id, withImage: false));

        $page->update(UpdatePageRequest::clean($data));
        $agency->touchContent();

        return back()->with('success', "Search settings for \"{$page->title}\" saved.");
    }

    private function settings(Agency $agency): AgencySettings
    {
        return AgencySettings::query()->withoutGlobalScopes()->firstOrCreate(['agency_id' => $agency->id]);
    }
}
