<?php

namespace App\Http\Controllers\Site;

use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\WebsitePage;
use App\Site\ResolvedPackage;
use App\Site\SeoBuilder;
use App\Site\SiteContext;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(SiteContext $site): Response
    {
        $seo = new SeoBuilder($site);
        $urls = [];

        if ($seo->siteIsIndexable()) {
            $pages = WebsitePage::query()
                ->where('status', PageStatus::Published)
                ->where('show_in_sitemap', true)
                ->where('type', '!=', PageType::ThankYou)
                ->where(fn ($q) => $q->whereNull('seo_robots')->orWhere('seo_robots', 'not like', '%noindex%'))
                ->orderBy('sort_order')->get();

            foreach ($pages as $page) {
                $urls[] = ['loc' => $site->url->canonical($page->path()), 'lastmod' => $page->updated_at, 'priority' => $page->isHome() ? '1.0' : '0.7'];
            }

            // Only packages that are indexable under the agency's duplicate-content policy are listed.
            $policy = $site->settings?->package_indexing ?? 'customised_only';

            $site->catalog->packages()
                ->filter(fn (ResolvedPackage $p) => $policy === 'all' || ($policy === 'customised_only' && $p->hasUniqueContent()))
                ->each(function (ResolvedPackage $p) use (&$urls, $site): void {
                    $urls[] = [
                        'loc' => $site->url->canonical('/packages/'.$p->slug()),
                        'lastmod' => $p->override?->updated_at ?? $p->master->content_updated_at ?? $p->master->updated_at,
                        'priority' => '0.8',
                    ];
                });
        }

        return response()
            ->view('site.system.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(SiteContext $site): Response
    {
        $indexable = (new SeoBuilder($site))->siteIsIndexable();

        $lines = $indexable
            ? ['User-agent: *', 'Allow: /', 'Disallow: /inquiry', 'Disallow: /thank-you', '', 'Sitemap: '.$site->url->canonical('/sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        if ($indexable && filled($site->settings?->robots_txt_extra)) {
            // Extra directives are plain text limited to robots.txt syntax characters.
            $lines[] = '';
            $lines[] = preg_replace('/[^\w\s:\/\-\.\*\$\?=&#]/u', '', (string) $site->settings->robots_txt_extra);
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
