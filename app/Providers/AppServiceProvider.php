<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Localization Carbon
        Carbon::setLocale(config('app.locale'));

        // Registrasi alias middleware permission agar bisa dipakai di route
        \Illuminate\Support\Facades\Route::aliasMiddleware('permission', \App\Http\Middleware\PermissionsMiddleware::class);

        View::composer('*', function ($view) {
            $view->with('setting', \App\Models\Settings::first());
        });
    }
}
