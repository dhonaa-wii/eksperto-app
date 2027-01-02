<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('access-admin', fn (User $user): bool => $user->is_admin === true);
        Gate::define('access-employer-requests', fn (User $user): bool => $user->canAccessEmployerProfile());
        Gate::define('view-employer-pages', fn (User $user): bool => $user->is_admin || $user->homeRoute() === 'jobseeker.dashboard');
        Gate::define('access-job-listings', fn (User $user): bool => $user->homeRoute() === 'jobseeker.dashboard');
    }
}
