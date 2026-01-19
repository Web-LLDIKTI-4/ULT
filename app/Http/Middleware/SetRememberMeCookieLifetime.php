<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetRememberMeCookieLifetime
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user sudah login dan memiliki remember token
        if (Auth::check() && Auth::viaRemember()) {
            // Set session lifetime ke 1 hari (1440 menit)
            config(['session.lifetime' => config('auth.remember_token_lifetime', 1440)]);
        }

        return $next($request);
    }
}
