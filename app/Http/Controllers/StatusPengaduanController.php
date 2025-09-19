<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusPengaduanController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->input('limit', 5);
        $query = $request->input('query', '');

        $status_pengaduan = \App\Models\StatusPengaduan::where('nama_status_pengaduan', 'like', "%$query%")
            ->paginate($limit);
        return view('status-pengaduan.index', compact('status_pengaduan'));
    }

    public function create()
    {
        return view('status-pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_status_pengaduan' => 'required|string|max:255',
        ]);

        \App\Models\StatusPengaduan::create($validated);

        return back()->with('success', 'Status Pengaduan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $status_pengaduan = \App\Models\StatusPengaduan::findOrFail($id);
        return view('status-pengaduan.edit', compact('status_pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $status_pengaduan = \App\Models\StatusPengaduan::findOrFail($id);

        $validated = $request->validate([
            'nama_status_pengaduan' => 'required|string|max:255',
        ]);

        $status_pengaduan->update($validated);

        return back()->with('success', 'Status Pengaduan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $status_pengaduan = \App\Models\StatusPengaduan::findOrFail($id);
        $status_pengaduan->delete();

        return back()->with('success', 'Status Pengaduan berhasil dihapus.');
    }
}
