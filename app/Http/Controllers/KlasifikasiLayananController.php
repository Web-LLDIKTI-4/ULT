<?php

namespace App\Http\Controllers;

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
        $query = \App\Models\KlasifikasiLayanan::query()->orderBy('nama_klasifikasi');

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

        \App\Models\KlasifikasiLayanan::create($request->all());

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
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::findOrFail($id);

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

        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::findOrFail($id);
        $klasifikasi_layanan->update($request->all());

        return back()->with('success', 'Klasifikasi layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::findOrFail($id);
            
            // Check related pengaduan
            if ($klasifikasi_layanan->pengaduan()->exists()) {
                return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            // Check related layanan ULT (many-to-many)
            if ($klasifikasi_layanan->layanan_ult()->exists()) {
                return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }

            $klasifikasi_layanan->delete();

            return back()->with('success', 'Klasifikasi Layanan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Klasifikasi Layanan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Klasifikasi Layanan.');
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls|max:2048',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes' => 'Format file tidak didukung. Gunakan file dengan ekstensi xlsx, csv, atau xls.',
            'file.max' => 'Ukuran file maksimal 2MB.',
        ]);

        // Proses impor file
        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KlasifikasiLayananImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export klasifikasi layanan to Excel.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\KlasifikasiLayananExport, 'klasifikasi-layanan.xlsx');
    }
}
