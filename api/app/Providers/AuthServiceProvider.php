<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
         Gate::define('edit-profile', function (User $user) {
            return $user->hasPermission('edit-profile');
        });
        Gate::define('manege-owner-pages', function (User $user) {
            return $user->hasPermission('manege-owner-pages');
        });
        Gate::define('manage-owner-product', function (User $user) {
            return $user->hasPermission('manage-owner-product');
        });
        Gate::define('manege-pages', function (User $user) {
            return $user->hasPermission('manege-pages');
        });
        Gate::define('manage-RBAC', function (User $user) {
            return $user->hasPermission('manage-RBAC');
        });
    }
}
