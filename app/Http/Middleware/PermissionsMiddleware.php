<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PermissionsMiddleware
{
    /** Akhiran nama route => hak di menu Role yang wajib dimiliki */
    public const ABILITIES = [
        'create' => 'can_create',
        'store' => 'can_create',
        'import' => 'can_create',
        'show' => 'can_show',
        'file' => 'can_show',
        'fileDokumentasi' => 'can_show',
        'fileRapat' => 'can_show',
        'filePenyelesaian' => 'can_show',
        'edit' => 'can_update',
        'update' => 'can_update',
        'update_status' => 'can_update',
        'sync' => 'can_update',
        'sync-json' => 'can_update',
        'deleteFileDokumentasi' => 'can_update',
        'deleteFileRapat' => 'can_update',
        'destroy' => 'can_delete',
        'updateStatus' => 'can_update_status_penerimaan_berkas',
        'updateSignPegawai' => 'can_sign_pegawai',
    ];

    /** Permission tanpa hak per aksi: pengusul hanya mengelola datanya sendiri */
    public const WITHOUT_ABILITIES = ['pengusul'];

    public function handle(Request $request, Closure $next, $permissions): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $permissionsArray = is_array($permissions) ? $permissions : explode('|', $permissions);
        $ability = self::ABILITIES[Str::afterLast((string) $request->route()?->getName(), '.')] ?? null;

        foreach ($permissionsArray as $permission) {
            if ($this->allowed($user, $permission, $ability)) {
                return $next($request);
            }
        }

        abort(403); // Forbidden
    }

    private function allowed(User $user, string $permission, ?string $ability): bool
    {
        if (! $ability || in_array($permission, self::WITHOUT_ABILITIES, true)) {
            return $user->hasPermission($permission);
        }

        $access = $user->getPermissionAccess($permission);

        return $access->has_permission && $access->{$ability};
    }
}
