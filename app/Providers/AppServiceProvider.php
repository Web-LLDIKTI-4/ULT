<?php

namespace App\Providers;

use App\Services\ProductionApiClient;
// use Illuminate\Pagination\Paginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient;
    }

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

        // \Log::info('AppServiceProvider boot running...');

        // if ($this->productionApi->isEnabled()) {
        //     \Log::info('Production API enabled.');

        //     View::composer('*', function ($view) {
        //         $view->with('setting', $this->productionApi->getSetting());
        //     });

        //     \Log::info('Settings: ', (array) $this->productionApi->getSetting());
        // } else {
        //     \Log::info('Production API NOT enabled. Using local settings.');

        //     View::composer('*', function ($view) {
        //         $view->with('setting', \App\Models\Settings::first());
        //     });
        // }

        View::composer('*', function ($view) {
            $view->with('setting', \App\Models\Settings::first());
        });

        // Blade directive for permission access check
        \Blade::if('canAccess', function ($permissionName, $action = null) {
            if (! auth()->check()) {
                return false;
            }

            $access = auth()->user()->getPermissionAccess($permissionName);

            if (! $action) {
                return $access->has_permission;
            }

            // Check specific action (create, show, update, delete)
            $actionKey = 'can_'.$action;

            return $access->has_permission && ($access->{$actionKey} ?? false);
        });
    }
}
