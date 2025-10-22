<?php

namespace App\Providers;

use Carbon\Carbon;
// use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        // Pagination
        // Paginator::useBootstrapFive();

        // Localization Carbon
        Carbon::setLocale(config('app.locale'));

        View::composer('*', function ($view) {
            $view->with('setting', \App\Models\Settings::first());
        });

        // Blade directive for permission access check
        \Blade::if('canAccess', function ($permissionName, $action = null) {
            if (!auth()->check()) {
                return false;
            }
            
            $access = auth()->user()->getPermissionAccess($permissionName);
            
            if (!$action) {
                return $access->has_permission;
            }
            
            // Check specific action (create, show, update, delete)
            $actionKey = 'can_' . $action;
            return $access->has_permission && ($access->{$actionKey} ?? false);
        });
    }
}
