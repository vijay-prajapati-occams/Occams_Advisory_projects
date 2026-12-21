<?php

namespace App\Http\Middleware;

use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cookieless, aggregate analytics: one counter per agency / day / path.
 * No visitor identifiers are stored. Counting happens after the response has been sent.
 */
class TrackPageView
{
    private const string BOTS = '/bot|crawl|spider|slurp|preview|monitor|headless|lighthouse|pingdom|curl|wget|python|scrapy|httpclient/i';

    public function __construct(private readonly TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || ! $this->tenant->check()
            || $this->tenant->isPreview()
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || preg_match(self::BOTS, (string) $request->userAgent())
            || $request->userAgent() === null) {
            return;
        }

        try {
            DB::table('page_view_stats')->upsert(
                [[
                    'agency_id' => $this->tenant->id(),
                    'travel_package_id' => $request->attributes->get('tracked_package_id'),
                    'date' => now()->toDateString(),
                    'path' => Str::limit('/'.ltrim($request->path(), '/'), 290, ''),
                    'views' => 1,
                ]],
                ['agency_id', 'date', 'path'],
                ['views' => DB::raw('page_view_stats.views + 1')],
            );
        } catch (\Throwable $e) {
            report($e); // analytics must never break a page
        }
    }
}
