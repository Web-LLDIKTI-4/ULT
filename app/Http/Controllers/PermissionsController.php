<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $setting = \App\Models\Settings::first();

        $query = $request->query('query');
        $limit = $request->query('limit', 5);
        
        $permissions = \App\Models\Permissions::query()
            ->when($query, function($q) use ($query) {
                $q->where('permission_name', 'like', '%' . $query . '%');
            })
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('permissions.index', compact('permissions', 'setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
