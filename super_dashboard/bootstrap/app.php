<?php

use App\Exceptions\WebsiteNotReadyException;
use App\Http\Middleware\CacheSitePage;
use App\Http\Middleware\EnsureCentralDomain;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\TrackPageView;
use App\Tenancy\HostNormalizer;
use App\Tenancy\TrustedHosts;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reject requests whose Host header is not a central domain, a managed subdomain
        // or a verified custom domain (active outside local/testing environments).
        $middleware->trustHosts(at: fn () => TrustedHosts::patterns(), subdomains: false);

        $middleware->web(append: [SecurityHeaders::class]);

        // Dashboard + auth routes: central domain only.
        $middleware->group('central', [EnsureCentralDomain::class, HandleInertiaRequests::class]);

        // Public agency websites: resolved from the hostname.
        $middleware->group('tenant', [ResolveTenant::class, TrackPageView::class, CacheSitePage::class]);

        $middleware->alias(['active' => EnsureUserIsActive::class]);

        // Host checks must run before authentication, so the dashboard does not even redirect on agency hostnames.
        $middleware->prependToPriorityList(\Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class, EnsureCentralDomain::class);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // A website that fails its go-live checks is a user-facing validation problem, not a server error.
        $exceptions->render(function (WebsiteNotReadyException $e, Request $request) {
            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return response()->json(['message' => $e->getMessage(), 'problems' => $e->problems], 422);
            }

            return back()->with('error', $e->getMessage());
        });

        $exceptions->dontReport(WebsiteNotReadyException::class);

        // Friendly dashboard error pages (the framework's debug page is kept while APP_DEBUG is on).
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $host = HostNormalizer::normalize($request->getHost());
            $isDashboard = $host !== null && HostNormalizer::isCentral($host);

            if ($isDashboard && ! config('app.debug') && ! app()->bound(\App\Site\SiteContext::class) && in_array($response->getStatusCode(), [403, 404, 500, 503], true)) {
                return Inertia::render('Error', ['status' => $response->getStatusCode()])
                    ->toResponse($request)->setStatusCode($response->getStatusCode());
            }

            // Agency websites get their own themed "not found" page.
            if ($response->getStatusCode() === 404 && app()->bound(\App\Site\SiteContext::class) && ! $request->expectsJson() && ! $request->header('X-Inertia')) {
                $site = app(\App\Site\SiteContext::class);

                return response()->view($site->view('pages.not-found'), [
                    'seo' => new \App\Site\Seo(title: 'Page not found | '.$site->name(), robots: 'noindex,follow'),
                ], 404);
            }

            if ($isDashboard && $response->getStatusCode() === 419) {
                return back()->with('error', 'Your session expired. Please try again.');
            }

            return $response;
        });
    })->create();
