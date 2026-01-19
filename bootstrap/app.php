<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\PermissionsMiddleware;
use App\Http\Middleware\SetRememberMeCookieLifetime;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => CheckRole::class,
            'permissions' => PermissionsMiddleware::class,
            'remember.lifetime' => SetRememberMeCookieLifetime::class,
        ]);
        
        // Add to web middleware group
        $middleware->web(append: [
            SetRememberMeCookieLifetime::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
