<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->roles->jenis_role;

        if (!in_array($userRole, $roles)) {
            abort(403, 'Kamu tidak memiliki akses halaman ini.');
        }

        return $next($request);
    }
}