<?php

namespace App\Http\Middleware;

use App\Enums\AgencyStatus;
use App\Site\SiteContext;
use App\Tenancy\TenantContext;
use App\Site\SiteContextFactory;
use App\Tenancy\DomainResolver;
use App\Tenancy\HostNormalizer;
use App\Tenancy\PreviewAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the agency website for the incoming hostname.
 *
 *  1. normalise the Host header (reject anything that is not a valid hostname)
 *  2. match it against an ACTIVE managed subdomain or verified custom domain
 *  3. enforce the publication status (draft / preview / suspended / archived are not public)
 *  4. boot the tenant context: brand, theme, navigation, URL generator
 */
class ResolveTenant
{
    public function __construct(
        private readonly DomainResolver $resolver,
        private readonly PreviewAccess $previews,
        private readonly SiteContextFactory $sites,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Start from a clean slate – no state may carry over from a previous request on a long-lived worker.
        app(TenantContext::class)->forget();
        app()->forgetInstance(SiteContext::class);

        $host = HostNormalizer::normalize($request->getHost());

        if ($host === null) {
            abort(400, 'Invalid host.');
        }

        if (HostNormalizer::isCentral($host)) {
            // The central domain has no public website of its own.
            return $request->path() === '/' ? redirect()->route('admin.dashboard') : abort(404);
        }

        $agency = $this->resolver->resolve($host);

        if ($agency === null) {
            return $this->unavailable(404, 'not-found');
        }

        // ?preview=<token> swaps the token for a short-lived cookie and redirects to the clean URL.
        if ($redirect = $this->previews->handleTokenExchange($request, $agency)) {
            return $redirect;
        }

        $preview = $this->previews->allows($request, $agency);

        $blocked = match ($agency->status) {
            AgencyStatus::Published => null,
            AgencyStatus::Suspended => $preview ? null : $this->unavailable(503, 'suspended', $agency->name),
            AgencyStatus::Archived => $this->unavailable(410, 'not-found'),
            default => $preview ? null : $this->unavailable(404, 'not-found'),   // draft & preview: never public
        };

        if ($blocked) {
            return $blocked;
        }

        $this->sites->boot($agency, $preview, '', $request);

        $response = $next($request);

        if ($preview) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }

    private function unavailable(int $status, string $view, ?string $name = null): Response
    {
        return response()
            ->view('site.system.'.$view, ['name' => $name], $status)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
