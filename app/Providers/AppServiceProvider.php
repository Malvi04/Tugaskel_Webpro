<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFour();

        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('staff', fn (User $user) => $user->isStaff());
        Gate::define('technician', fn (User $user) => $user->isTechnician());
        Gate::define('owner', fn (User $user) => $user->isOwner());
        Gate::define('admin-or-owner', fn (User $user) => $user->isAdmin() || $user->isOwner());
        Gate::define('can-request-items', fn (User $user) => $user->isStaff() || $user->isTechnician());
        Gate::define('can-report-damage', fn (User $user) => $user->isAdmin() || $user->isStaff());
        Gate::define('can-manage-maintenance', fn (User $user) => $user->isAdmin() || $user->isTechnician());
    }
}
