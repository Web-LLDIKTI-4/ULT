<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlatformPengaduanController extends Controller
{
    public function index(Request $request) {
        return view('platform-pengaduan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\PlatformPengaduan::query()->orderBy('nama_platform');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'platform-pengaduan',
                    'accessName' => 'manage-platform-pengaduan',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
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
        try {
            $platform_pengaduan = \App\Models\PlatformPengaduan::findOrFail($id);

            if ($platform_pengaduan->pengaduan()->exists()) {
                return redirect()->route('platform-pengaduan.index')->with('error', 'Platform Pengaduan tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            $platform_pengaduan->delete();
            return redirect()->route('platform-pengaduan.index')->with('success', 'Platform Pengaduan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('platform-pengaduan.index')->with('error', 'Platform Pengaduan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return redirect()->route('platform-pengaduan.index')->with('error', 'Terjadi kesalahan saat menghapus Platform Pengaduan.');
        }
    }
}
