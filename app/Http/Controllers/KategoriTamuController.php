<?php

namespace App\Http\Controllers;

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
        $query = \App\Models\KategoriTamu::query()->orderBy('nama_kategori');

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

        \App\Models\KategoriTamu::create($validated);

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
        $kategori_tamu = \App\Models\KategoriTamu::findOrFail($id);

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

        $kategori_tamu = \App\Models\KategoriTamu::findOrFail($id);
        $kategori_tamu->update($validated);

        return back()->with('success', 'Kategori tamu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $kategori_tamu = \App\Models\KategoriTamu::findOrFail($id);
            
            // Check if kategori tamu is being used by pengaduan
            if ($kategori_tamu->pengaduan()->exists()) {
                return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }
            
            // Check if kategori tamu is being used by layanan ULT
            if ($kategori_tamu->layanan_ult()->exists()) {
                return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }
            
            $kategori_tamu->delete();

            return back()->with('success', 'Kategori tamu berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Kategori tamu tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    /**
     * Import kategori tamu from an Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.file' => 'File harus berupa file.',
            'file.mimes' => 'File harus berformat xlsx, csv, atau xls.',
        ]);

        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KategoriTamuImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export kategori tamu to an Excel file.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\KategoriTamuExport, 'kategori-tamu.xlsx');
    }
}
