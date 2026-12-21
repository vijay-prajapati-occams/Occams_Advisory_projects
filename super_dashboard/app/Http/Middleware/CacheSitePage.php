<?php

namespace App\Http\Middleware;

use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Full-page cache for published agency websites (Redis in production).
 *
 * - Key = agency id + its content_version + full URL. Every change that affects a site calls
 *   Agency::touchContent(), which bumps the version, so stale pages are never served – there is
 *   nothing to purge by hand.
 * - Never used for previews, non-GET requests, responses carrying flash / validation state,
 *   or anything that is not a successful HTML page.
 * - The CSRF token is swapped for a placeholder before storing and re-inserted per visitor,
 *   so forms on cached pages keep working and one visitor's token is never served to another.
 */
class CacheSitePage
{
    private const string TOKEN_PLACEHOLDER = '%%TAF_CSRF%%';

    public function __construct(private readonly Cache $cache, private readonly TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): SymfonyResponse
    {
        if (! $this->cacheable($request)) {
            return $next($request);
        }

        $agency = $this->tenant->agencyOrFail();
        $key = sprintf('site-page:%d:%d:%s', $agency->id, $agency->content_version, sha1($request->getHost().'|'.$request->getRequestUri()));

        $cached = $this->cache->get($key);

        if (is_array($cached)) {
            return response(str_replace(self::TOKEN_PLACEHOLDER, csrf_token(), $cached['body']), 200, [
                'Content-Type' => $cached['type'],
                'X-Site-Cache' => 'HIT',
            ]);
        }

        $response = $next($request);

        if ($response instanceof Response
            && $response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && ! $request->session()->has('errors')) {
            $this->cache->put($key, [
                'body' => str_replace(csrf_token(), self::TOKEN_PLACEHOLDER, (string) $response->getContent()),
                'type' => $response->headers->get('Content-Type'),
            ], (int) config('tenancy.page_cache.ttl', 600));

            $response->headers->set('X-Site-Cache', 'MISS');
        }

        return $response;
    }

    private function cacheable(Request $request): bool
    {
        if (! config('tenancy.page_cache.enabled') || ! $request->isMethod('GET') || ! $this->tenant->check() || $this->tenant->isPreview()) {
            return false;
        }

        if ($request->path() === 'sitemap.xml' || $request->path() === 'robots.txt') {
            return false;
        }

        // Pages rendered right after a form post carry per-visitor messages / old input.
        $session = $request->hasSession() ? $request->session() : null;

        return $session === null || (! $session->has('errors') && ! $session->has('inquiry_notice') && empty($session->get('_flash.old')) && ! $session->hasOldInput());
    }
}
