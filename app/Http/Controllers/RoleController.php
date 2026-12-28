<?php

namespace App\Http\Controllers;

use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    private const HAK = [
        'can_create',
        'can_show',
        'can_update',
        'can_delete',
        'can_update_status_penerimaan_berkas',
        'can_sign_pegawai',
    ];

    private const ATURAN_HAK_AKSES = [
        'permissions' => 'required|array',
        'permissions.*' => 'integer|exists:permissions,id',
        'permission_accesses' => 'nullable|array',
        'permission_accesses.*.*' => 'nullable|boolean',
    ];

    private const PESAN = [
        'jenis_role.required' => 'Jenis role harus diisi.',
        'jenis_role.unique' => 'Jenis role sudah ada.',
        'permissions.required' => 'Pilih minimal satu hak akses.',
        'permissions.*.exists' => 'Hak akses tidak valid.',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('roles.index');
    }

    public function getData()
    {
        $roles = Role::orderBy('jenis_role');

        return datatables()->eloquent($roles)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'roles',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-roles',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permissions::get();

        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_role' => 'required|max:100|unique:role,jenis_role',
            ...self::ATURAN_HAK_AKSES,
        ], self::PESAN);

        \DB::beginTransaction();
        try {
            $role = Role::create(['jenis_role' => $request->jenis_role]);
            $this->simpanHakAkses($role, $request);

            \DB::commit();

            return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan.');
        } catch (\Exception $e) {
            \DB::rollBack();

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        // Get permission accesses for this role
        $permissionAccesses = PermissionAccess::where('roleid', $role->id)
            ->with('permission')
            ->get()
            ->keyBy('permissionsid');

        return view('roles.show', compact('role', 'permissionAccesses'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->pastikanBolehUbah($id);

        $role = Role::findOrFail($id);
        $permissions = Permissions::get();
        $selectedPermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'selectedPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->pastikanBolehUbah($id);

        $request->validate([
            'jenis_role' => 'required|max:100|unique:role,jenis_role,'.$id,
            ...self::ATURAN_HAK_AKSES,
        ], self::PESAN);

        \DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);
            $role->update(['jenis_role' => $request->jenis_role]);
            $this->simpanHakAkses($role, $request);

            \DB::commit();

            return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
        } catch (\Exception $e) {
            \DB::rollBack();

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $role = Role::findOrFail($id);

            // Prevent deletion of Administrator role
            if ($role->id == 1) {
                return back()->with('error', 'Role Administrator tidak dapat dihapus.');
            }

            // Check related pengguna
            if ($role->user()->exists()) {
                return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh data pengguna.');
            }

            // Detach permissions before deleting
            $role->permissions()->detach();
            
            // Delete permission accesses
            PermissionAccess::where('roleid', $role->id)->delete();
            
            $role->delete();

            return back()->with('success', 'Role berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Role.');
        }
    }

    /** Simpan hak akses terpilih beserta rinciannya, lalu buang rincian yang tidak dipilih lagi */
    private function simpanHakAkses(Role $role, Request $request): void
    {
        $role->permissions()->sync($request->permissions);

        foreach (Permissions::findMany($request->permissions) as $permission) {
            $dipilih = fn (string $hak) => $request->boolean("permission_accesses.{$permission->id}.{$hak}");

            PermissionAccess::updateOrCreate(
                ['roleid' => $role->id, 'permissionsid' => $permission->id],
                collect(self::HAK)->mapWithKeys(fn ($hak) => [$hak => $dipilih($hak)])->all()
                    + ['can_view_dashboard' => $permission->punyaDashboard() && $dipilih('can_view_dashboard')]
            );
        }

        PermissionAccess::where('roleid', $role->id)->whereNotIn('permissionsid', $request->permissions)->delete();
    }

    /** Hak role Superadmin hanya boleh diubah oleh Superadmin */
    private function pastikanBolehUbah(string $id): void
    {
        abort_if((int) $id === User::ROLE_SUPERADMIN && ! auth()->user()->isSuperadmin(), 403);
    }
}
