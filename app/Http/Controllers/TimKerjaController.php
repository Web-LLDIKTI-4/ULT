<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TimKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();

        $limit = request()->query('limit', 5);
        $query = request()->query('query');

        $tim_kerja = \App\Models\TimKerja::where('nama_tim', 'like', '%' . $query . '%')
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('tim-kerja.index', compact('setting', 'tim_kerja'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        return view('tim-kerja.create', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tim' => 'required|max:100',
        ], [
            'nama_tim.required' => 'Nama tim harus diisi.',
            'nama_tim.max' => 'Nama tim tidak boleh lebih dari 100 karakter.',
        ]);

        \App\Models\TimKerja::create($request->all());

        return back()->with('success', 'Tim kerja berhasil ditambahkan.');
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
        $tim_kerja = \App\Models\TimKerja::findOrFail($id);
        return view('tim-kerja.edit', compact('setting', 'tim_kerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_tim' => 'required|max:100',
        ], [
            'nama_tim.required' => 'Nama tim harus diisi.',
            'nama_tim.max' => 'Nama tim tidak boleh lebih dari 100 karakter.',
        ]);

        $tim_kerja = \App\Models\TimKerja::findOrFail($id);
        $tim_kerja->update($request->all());

        return back()->with('success', 'Tim kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tim_kerja = \App\Models\TimKerja::findOrFail($id);
        $tim_kerja->delete();

        return back()->with('success', 'Tim kerja berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa file Excel atau CSV.'
        ]);

        // Import the file using the appropriate import class
        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\TimKerjaImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export the tim kerja data to an Excel file.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\TimKerjaExport, 'tim-kerja.xlsx');
    }   
}
