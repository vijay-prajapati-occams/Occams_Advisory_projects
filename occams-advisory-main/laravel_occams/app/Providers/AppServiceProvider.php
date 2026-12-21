<?php

namespace App\Providers;

use App\Models\Lead;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();

        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        Gate::define('view-leads', function ($user) {
            return $user !== null;
        });

        Gate::define('delete-leads', function ($user) {
            return $user->hasRole('Super Admin') || $user->hasRole('Full Access');
        });

        Gate::define('assign-leads', function ($user) {
            return $user->hasRole('Super Admin') || $user->hasRole('Full Access');
        });

        Gate::define('update-lead-status', function ($user, Lead $lead) {
            return $user->hasRole('Full Access') || (int) $lead->assigned_to === (int) $user->id;
        });
    }
}
