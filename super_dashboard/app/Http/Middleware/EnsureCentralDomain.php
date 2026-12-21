<?php

namespace App\Http\Middleware;

use App\Site\SiteContext;
use App\Tenancy\HostNormalizer;
use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dashboard and authentication routes exist only on the central domain(s).
 * On an agency hostname they simply do not exist (404), so a tenant domain can never expose the admin.
 */
class EnsureCentralDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = HostNormalizer::normalize($request->getHost());

        abort_if($host === null || ! HostNormalizer::isCentral($host), 404);

        // The dashboard never runs inside a tenant: clear anything left over on a long-lived worker.
        app(TenantContext::class)->forget();
        app()->forgetInstance(SiteContext::class);

        return $next($request);
    }
}
