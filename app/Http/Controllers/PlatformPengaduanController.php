<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlatformPengaduanController extends Controller
{
    public function index(Request $request) {
        $limit = $request->input('limit', 10);
        $query = $request->input('query', '');

        $platform_pengaduan = \App\Models\PlatformPengaduan::where('nama_platform', 'like', "%$query%")->paginate($limit);
        return view('platform-pengaduan.index', compact('platform_pengaduan'));
    }

    public function create() {
        return view('platform-pengaduan.create');
    }

    public function edit($id) {
        $platform_pengaduan = \App\Models\PlatformPengaduan::findOrFail($id);
        return view('platform-pengaduan.edit', compact('platform_pengaduan'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_platform' => 'required|string|max:100|unique:platform_pengaduan,nama_platform',
        ]);

        \App\Models\PlatformPengaduan::create([
            'nama_platform' => $request->input('nama_platform'),
        ]);

        return back()->with('success', 'Platform Pengaduan berhasil ditambahkan.');
    }

    public function update(Request $request, $id) {
        $platform_pengaduan = \App\Models\PlatformPengaduan::findOrFail($id);

        $request->validate([
            'nama_platform' => 'required|string|max:100|unique:platform_pengaduan,nama_platform,' . $platform_pengaduan->id,
        ]);

        $platform_pengaduan->update([
            'nama_platform' => $request->input('nama_platform'),
        ]);

        return back()->with('success', 'Platform Pengaduan berhasil diperbarui.');
    }

    public function destroy($id) {
        $platform_pengaduan = \App\Models\PlatformPengaduan::findOrFail($id);
        $platform_pengaduan->delete();

        return back()->with('success', 'Platform Pengaduan berhasil dihapus.');
    }
}
