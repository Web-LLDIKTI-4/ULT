<?php

namespace App\Providers;

use App\Database\ProductionApiConnection;
use App\Services\ProductionApiClient;
// use Illuminate\Pagination\Paginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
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

        DB::extend('production_api', fn ($config, $name) => new ProductionApiConnection($this->productionApi, $config + ['name' => $name]));

        // Add custom Request macro for real IP address
        \Illuminate\Http\Request::macro('realIp', function () {
            return get_real_ip();
        });

        // Add custom Request macro for location from IP
        \Illuminate\Http\Request::macro('ipLocation', function () {
            return get_location_from_ip($this->realIp());
        });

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
