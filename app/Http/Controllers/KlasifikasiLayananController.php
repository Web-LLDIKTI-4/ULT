<?php

namespace App\Http\Controllers;

use App\Models\KlasifikasiLayanan;

use Illuminate\Http\Request;

class KlasifikasiLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('klasifikasi-layanan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = KlasifikasiLayanan::query()->orderBy('nama_klasifikasi');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'klasifikasi-layanan',
                    'accessName' => 'manage-klasifikasi-layanan',
                    'useDataAttribute' => true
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
        return view('klasifikasi-layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_klasifikasi' => 'required|max:100|unique:klasifikasi_layanan,nama_klasifikasi',
        ], [
            'nama_klasifikasi.required' => 'Nama klasifikasi layanan harus diisi.',
            'nama_klasifikasi.max' => 'Nama klasifikasi layanan tidak boleh lebih dari 100 karakter.',
            'nama_klasifikasi.unique' => 'Nama klasifikasi layanan sudah ada.',
        ]);

        KlasifikasiLayanan::create($request->all());

        auth()->user()->logPengguna($request, 'Tambah Klasifikasi Layanan', 'Menambahkan klasifikasi layanan dengan nama: '.$request->nama_klasifikasi);

        return back()->with('success', 'Klasifikasi layanan berhasil ditambahkan.');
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
        $klasifikasi_layanan = KlasifikasiLayanan::findOrFail($id);

        return view('klasifikasi-layanan.edit', compact('klasifikasi_layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_klasifikasi' => 'required|max:100|unique:klasifikasi_layanan,nama_klasifikasi,'.$id,
        ], [
            'nama_klasifikasi.required' => 'Nama klasifikasi layanan harus diisi.',
            'nama_klasifikasi.max' => 'Nama klasifikasi layanan tidak boleh lebih dari 100 karakter.',
            'nama_klasifikasi.unique' => 'Nama klasifikasi layanan sudah ada.',
        ]);

        $klasifikasi_layanan = KlasifikasiLayanan::findOrFail($id);
        $klasifikasi_layanan->update($request->all());

        auth()->user()->logPengguna($request, 'Update Klasifikasi Layanan', 'Memperbarui klasifikasi layanan dengan nama: '.$request->nama_klasifikasi);

        return back()->with('success', 'Klasifikasi layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $klasifikasi_layanan = KlasifikasiLayanan::findOrFail($id);
            
            // Check related pengaduan
            if ($klasifikasi_layanan->pengaduan()->exists()) {
                auth()->user()->logPengguna($request, 'Hapus Klasifikasi Layanan', 'Menghapus klasifikasi layanan dengan nama: '.$klasifikasi_layanan->nama_klasifikasi);
                return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            // Check related layanan ULT (many-to-many)
            if ($klasifikasi_layanan->layanan_ult()->exists()) {
                auth()->user()->logPengguna($request, 'Hapus Klasifikasi Layanan', 'Menghapus klasifikasi layanan dengan nama: '.$klasifikasi_layanan->nama_klasifikasi);
                return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }

            auth()->user()->logPengguna($request, 'Hapus Klasifikasi Layanan', 'Menghapus klasifikasi layanan dengan nama: '.$klasifikasi_layanan->nama_klasifikasi);
            $klasifikasi_layanan->delete();

            return back()->with('success', 'Klasifikasi Layanan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Klasifikasi Layanan', 'Gagal menghapus klasifikasi layanan dengan nama: '.$klasifikasi_layanan->nama_klasifikasi.' karena masih memiliki data terkait.');
            return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Klasifikasi Layanan', 'Gagal menghapus klasifikasi layanan dengan nama: '.$klasifikasi_layanan->nama_klasifikasi.' karena terjadi kesalahan.');
            return back()->with('error', 'Terjadi kesalahan saat menghapus Klasifikasi Layanan.');
        }
    }
}
