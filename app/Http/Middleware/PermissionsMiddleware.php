<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class PermissionsMiddleware
{
    public function handle(Request $request, Closure $next, $permissions): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        // Convert permissions string to array if necessary
        $permissionsArray = is_array($permissions) ? $permissions : explode('|', $permissions);

        foreach ($permissionsArray as $permission) {
            if ($user->hasPermission($permission)) {
                return $next($request);
            }
        }

        abort(403); // Forbidden
    }
}
