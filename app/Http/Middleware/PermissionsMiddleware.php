<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class PermissionsMiddleware
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        if (!$user->hasPermission($permission)) {
            abort(403, 'Anda tidak punya akses.');
        }
        return $next($request);
    }
}
