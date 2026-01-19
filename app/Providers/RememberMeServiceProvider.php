<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RememberMeServiceProvider extends ServiceProvider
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
        // Set remember token lifetime to 1 day (1440 minutes)
        config([
            'session.lifetime_remember' => config('auth.remember_token_lifetime', 1440)
        ]);
    }
}
