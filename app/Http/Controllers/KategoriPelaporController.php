<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriPelaporController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();

        $limit = request()->query('limit', 5);
        $query = request()->query('query');

        $kategori_pelapor = \App\Models\KategoriPelapor::where('nama_kategori', 'like', "%$query%")
            ->orderByDesc('created_at')
            ->paginate($limit);
        return view('kategori-pelapor.index', compact('setting', 'kategori_pelapor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        return view('kategori-pelapor.create', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.'
        ]);

        \App\Models\KategoriPelapor::create($validated);

        return back()->with('success', 'Kategori pelapor berhasil ditambahkan.');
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
        $kategori_pelapor = \App\Models\KategoriPelapor::findOrFail($id);
        return view('kategori-pelapor.edit', compact('setting', 'kategori_pelapor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.'
        ]);

        $kategori_pelapor = \App\Models\KategoriPelapor::findOrFail($id);
        $kategori_pelapor->update($validated);

        return back()->with('success', 'Kategori pelapor berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori_pelapor = \App\Models\KategoriPelapor::findOrFail($id);
        $kategori_pelapor->delete();

        return back()->with('success', 'Kategori pelapor berhasil dihapus.');
    }

    /**
     * Import kategori pelapor from an Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.file' => 'File harus berupa file.',
            'file.mimes' => 'File harus berformat xlsx, csv, atau xls.'
        ]);

        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KategoriPelaporImport(), $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export kategori pelapor to an Excel file.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\KategoriPelaporExport(), 'kategori-pelapor.xlsx');
    }
}
