<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 5);
        $search = $request->query('search');
        $services = \App\Models\Services::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })->paginate($limit);
        return view('antrian.services.index', compact('services'));
    }

    public function create()
    {
        return view('antrian.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'required|string|max:10',
            'padding' => 'required|integer|min:1|max:10',
            'is_active' => 'required|boolean',
        ]);

        \App\Models\Services::create([
            'name' => $request->name,
            'prefix' => strtoupper($request->prefix),
            'padding' => $request->padding,
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Layanan antrian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $service = \App\Models\Services::findOrFail($id);
        return view('antrian.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'required|string|max:10',
            'padding' => 'required|integer|min:1|max:10',
            'is_active' => 'required|boolean',
        ]);

        $service = \App\Models\Services::findOrFail($id);
        $service->update([
            'name' => $request->name,
            'prefix' => strtoupper($request->prefix),
            'padding' => $request->padding,
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Layanan antrian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = \App\Models\Services::findOrFail($id);
        $service->delete();
        return back()->with('success', 'Layanan antrian berhasil dihapus.');
    }
}
