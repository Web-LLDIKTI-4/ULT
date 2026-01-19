<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('roles.index');
    }

    public function getData()
    {
        $roles = \App\Models\Role::orderBy('jenis_role');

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
        $permissions = \App\Models\Permissions::get();

        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_role' => 'required|max:100|unique:role,jenis_role',
            'permissions' => 'required|array',
            'permission_accesses' => 'nullable|array',
            'permission_accesses.*.can_create' => 'nullable|boolean',
            'permission_accesses.*.can_show' => 'nullable|boolean',
            'permission_accesses.*.can_update' => 'nullable|boolean',
            'permission_accesses.*.can_delete' => 'nullable|boolean',
            'permission_accesses.*.can_update_status_penerimaan_berkas' => 'nullable|boolean',
            'permission_accesses.*.can_sign_pegawai' => 'nullable|boolean',
        ], [
            'jenis_role.required' => 'Jenis role harus diisi.',
            'jenis_role.unique' => 'Jenis role sudah ada.',
            'permissions.required' => 'Pilih minimal satu hak akses.',
        ]);

        \DB::beginTransaction();
        try {
            $role = \App\Models\Role::create(['jenis_role' => $request->jenis_role]);
            $role->permissions()->sync($request->permissions);

            // Save permission accesses (now with roleid for role-specific access)
            // Loop through all selected permissions
            foreach ($request->permissions as $permissionId) {
                $accesses = $request->input('permission_accesses.'.$permissionId, []);

                \App\Models\PermissionAccess::updateOrCreate(
                    [
                        'roleid' => $role->id,
                        'permissionsid' => $permissionId,
                    ],
                    [
                        'can_create' => ! empty($accesses['can_create']),
                        'can_show' => ! empty($accesses['can_show']),
                        'can_update' => ! empty($accesses['can_update']),
                        'can_delete' => ! empty($accesses['can_delete']),
                        'can_update_status_penerimaan_berkas' => ! empty($accesses['can_update_status_penerimaan_berkas']),
                        'can_sign_pegawai' => ! empty($accesses['can_sign_pegawai']),
                    ]
                );
            }

            // Delete permission accesses for permissions that are no longer selected
            \App\Models\PermissionAccess::where('roleid', $role->id)
                ->whereNotIn('permissionsid', $request->permissions)
                ->delete();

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
        $role = \App\Models\Role::with('permissions')->findOrFail($id);

        // Get permission accesses for this role
        $permissionAccesses = \App\Models\PermissionAccess::where('roleid', $role->id)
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
        $role = \App\Models\Role::findOrFail($id);
        $permissions = \App\Models\Permissions::get();
        $selectedPermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'selectedPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_role' => 'required|max:100|unique:role,jenis_role,'.$id,
            'permissions' => 'required|array',
            'permission_accesses' => 'nullable|array',
            'permission_accesses.*.can_create' => 'nullable|boolean',
            'permission_accesses.*.can_show' => 'nullable|boolean',
            'permission_accesses.*.can_update' => 'nullable|boolean',
            'permission_accesses.*.can_delete' => 'nullable|boolean',
            'permission_accesses.*.can_update_status_penerimaan_berkas' => 'nullable|boolean',
            'permission_accesses.*.can_sign_pegawai' => 'nullable|boolean',
        ], [
            'jenis_role.required' => 'Jenis role harus diisi.',
            'jenis_role.unique' => 'Jenis role sudah ada.',
            'permissions.required' => 'Pilih minimal satu hak akses.',
        ]);

        \DB::beginTransaction();
        try {
            $role = \App\Models\Role::findOrFail($id);
            $role->update(['jenis_role' => $request->jenis_role]);
            $role->permissions()->sync($request->permissions);

            // Update permission accesses (now with roleid for role-specific access)
            // Loop through all selected permissions
            foreach ($request->permissions as $permissionId) {
                $accesses = $request->input('permission_accesses.'.$permissionId, []);

                \App\Models\PermissionAccess::updateOrCreate(
                    [
                        'roleid' => $role->id,
                        'permissionsid' => $permissionId,
                    ],
                    [
                        'can_create' => ! empty($accesses['can_create']),
                        'can_show' => ! empty($accesses['can_show']),
                        'can_update' => ! empty($accesses['can_update']),
                        'can_delete' => ! empty($accesses['can_delete']),
                        'can_update_status_penerimaan_berkas' => ! empty($accesses['can_update_status_penerimaan_berkas']),
                        'can_sign_pegawai' => ! empty($accesses['can_sign_pegawai']),
                    ]
                );
            }

            // Delete permission accesses for permissions that are no longer selected
            \App\Models\PermissionAccess::where('roleid', $role->id)
                ->whereNotIn('permissionsid', $request->permissions)
                ->delete();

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
            $role = \App\Models\Role::findOrFail($id);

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
            \App\Models\PermissionAccess::where('roleid', $role->id)->delete();
            
            $role->delete();

            return back()->with('success', 'Role berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Role.');
        }
    }
}
