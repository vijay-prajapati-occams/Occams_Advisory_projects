<?php

namespace App\Providers;

use App\Models\Agency;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Domains\DnsDomainVerifier;
use App\Services\Domains\DomainVerifier;
use App\Services\Domains\FakeDomainVerifier;
use App\Sections\SectionRegistry;
use App\Site\SiteUrl;
use App\Support\Permissions;
use App\Tenancy\DomainResolver;
use App\Tenancy\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Scoped = one instance per request / queued job, so tenant state can never bleed between them.
        $this->app->scoped(TenantContext::class);
        $this->app->scoped(SiteUrl::class);
        $this->app->scoped(AuditLogger::class);

        $this->app->singleton(SectionRegistry::class);
        $this->app->singleton(DomainResolver::class, fn ($app) => new DomainResolver($app['cache.store']));

        $this->app->bind(DomainVerifier::class, fn () => match (config('tenancy.domain_verifier')) {
            'fake' => new FakeDomainVerifier,
            default => new DnsDomainVerifier,
        });
    }

    public function boot(): void
    {
        $this->configureAuthorization();
        $this->configureRateLimiting();

        Password::defaults(fn () => $this->app->isProduction()
            ? Password::min(10)->mixedCase()->numbers()->uncompromised()
            : Password::min(8));
    }

    private function configureAuthorization(): void
    {
        // Super Admins have complete access to every agency and every global setting.
        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);

        foreach (Permissions::slugs() as $slug) {
            Gate::define($slug, fn (User $user) => $user->hasPermission($slug));
        }

        // Tenant-level check used by every agency-scoped dashboard action:
        // the user needs the module permission AND must be assigned to that agency.
        Gate::define('agency', fn (User $user, Agency $agency, string $permission) => $user->hasPermission($permission) && $user->canAccessAgency($agency));
    }

    private function configureRateLimiting(): void
    {
        // Strict in production; relaxed locally so automated browser checks sharing one IP are not locked out.
        $loginAttempts = $this->app->isProduction() ? 5 : 300;

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute($loginAttempts)->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip()),
            Limit::perMinute($loginAttempts * 4)->by($request->ip()),
        ]);

        // Public inquiry forms: per visitor, per agency host.
        RateLimiter::for('inquiries', fn (Request $request) => [
            Limit::perMinute(4)->by('inq-min|'.$request->getHost().'|'.$request->ip()),
            Limit::perHour(20)->by('inq-hour|'.$request->getHost().'|'.$request->ip()),
        ]);

        RateLimiter::for('uploads', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));
    }
}
