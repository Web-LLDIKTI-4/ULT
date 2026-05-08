<?php

namespace App\Http\Controllers;

use App\Models\KategoriTamu;

use Illuminate\Http\Request;

class KategoriTamuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kategori-tamu.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = KategoriTamu::query()->orderBy('nama_kategori');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'kategori-tamu',
                    'accessName' => 'manage-kategori-tamu',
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
        return view('kategori-tamu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_tamu,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        KategoriTamu::create($validated);
        auth()->user()->logPengguna($request, 'Tambah Kategori Tamu', 'Menambahkan kategori tamu dengan nama: '.$request->nama_kategori);
        return back()->with('success', 'Kategori tamu berhasil ditambahkan.');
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
        $kategori_tamu = KategoriTamu::findOrFail($id);
        return view('kategori-tamu.edit', compact('kategori_tamu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_tamu,nama_kategori,'.$id,
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        $kategori_tamu = KategoriTamu::findOrFail($id);
        $kategori_tamu->update($validated);
        auth()->user()->logPengguna($request, 'Update Kategori Tamu', 'Memperbarui kategori tamu dengan nama: '.$request->nama_kategori);
        return back()->with('success', 'Kategori tamu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $kategori_tamu = KategoriTamu::findOrFail($id);
            
            // Check if kategori tamu is being used by pengaduan
            if ($kategori_tamu->pengaduan()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Tamu', 'Gagal menghapus kategori tamu dengan nama: '.$kategori_tamu->nama_kategori.' karena masih digunakan oleh data layanan informasi.');
                return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }
            
            // Check if kategori tamu is being used by layanan ULT
            if ($kategori_tamu->layanan_ult()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Tamu', 'Gagal menghapus kategori tamu dengan nama: '.$kategori_tamu->nama_kategori.' karena masih digunakan oleh data layanan ULT.');
                return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }
            
            auth()->user()->logPengguna($request, 'Hapus Kategori Tamu', 'Menghapus kategori tamu dengan nama: '.$kategori_tamu->nama_kategori);
            $kategori_tamu->delete();

            return back()->with('success', 'Kategori tamu berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Tamu', 'Gagal menghapus kategori tamu dengan nama: '.$kategori_tamu->nama_kategori.' karena masih memiliki data terkait.');
            return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Tamu', 'Gagal menghapus kategori tamu dengan nama: '.$kategori_tamu->nama_kategori.' karena terjadi kesalahan.');
            return back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
