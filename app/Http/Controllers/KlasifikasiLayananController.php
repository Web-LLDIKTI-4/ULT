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
        $setting = \App\Models\Settings::first();

        $query = request()->query('query');
        $limit = request()->query('limit', 5);

        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::where('nama_klasifikasi', 'like', '%' . $query . '%')
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('klasifikasi-layanan.index', compact('setting', 'klasifikasi_layanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        return view('klasifikasi-layanan.create', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_klasifikasi' => 'required|max:100',
        ], [
            'nama_klasifikasi.required' => 'Nama klasifikasi layanan harus diisi.',
            'nama_klasifikasi.max' => 'Nama klasifikasi layanan tidak boleh lebih dari 100 karakter.',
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
        $setting = \App\Models\Settings::first();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::findOrFail($id);

        return view('klasifikasi-layanan.edit', compact('setting', 'klasifikasi_layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_klasifikasi' => 'required|max:100',
        ], [
            'nama_klasifikasi.required' => 'Nama klasifikasi layanan harus diisi.',
            'nama_klasifikasi.max' => 'Nama klasifikasi layanan tidak boleh lebih dari 100 karakter.',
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
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::findOrFail($id);
        $klasifikasi_layanan->delete();

        return back()->with('success', 'Klasifikasi layanan berhasil dihapus.');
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
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KlasifikasiLayananImport(), $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export klasifikasi layanan to Excel.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\KlasifikasiLayananExport(), 'klasifikasi-layanan.xlsx');
    } 
}
