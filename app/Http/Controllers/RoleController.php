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
        $setting = \App\Models\Settings::first();

        $query = $request->query('query');
        $limit = $request->query('limit', 5);
        
        $roles = \App\Models\Role::query()
            ->when($query, function($q) use ($query) {
                $q->where('jenis_role', 'like', '%' . $query . '%');
            })
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('roles.index', compact('roles', 'setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        $permissions = \App\Models\Permissions::get();
        return view('roles.create', compact('permissions', 'setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_role' => 'required|max:100',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'jenis_role.required' => 'Jenis role harus diisi.',
            'permissions.required' => 'Pilih minimal satu hak akses.',
            'permissions.*.exists' => 'Hak akses yang dipilih tidak valid.'
        ]);

        $role = \App\Models\Role::create(['jenis_role' => $request->jenis_role]);
        $role->permissions()->sync($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $setting = \App\Models\Settings::first();
        $role = \App\Models\Role::findOrFail($id);
        $permissions = \App\Models\Permissions::get();
        $selectedPermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.update', compact('role', 'permissions', 'selectedPermissions', 'setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_role' => 'required|max:100',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'jenis_role.required' => 'Jenis role harus diisi.',
            'permissions.required' => 'Pilih minimal satu hak akses.',
            'permissions.*.exists' => 'Hak akses yang dipilih tidak valid.'
        ]);

        $role = \App\Models\Role::findOrFail($id);
        $role->update(['jenis_role' => $request->jenis_role]);
        $role->permissions()->sync($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = \App\Models\Role::findOrFail($id);
        $role->delete();
        $role->permissions()->detach();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
