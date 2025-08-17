<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();

        $limit = request()->query('limit', 5);
        $query = request()->query('query');


        $status_layanan = \App\Models\StatusLayanan::where('nama_status', 'like', '%' . $query . '%')
            ->orderByDesc('created_at')
            ->paginate($limit);
            
        return view('status-layanan.index', compact('setting', 'status_layanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        return view('status-layanan.create', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_status' => 'required|max:100'
        ], [
            'nama_status.required' => 'Nama status layanan harus diisi.',
            'nama_status.max' => 'Nama status layanan tidak boleh lebih dari 100 karakter.'
        ]);

        \App\Models\StatusLayanan::create($request->all());

        return back()->with('success', 'Status Layanan created successfully.');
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
        $status_layanan = \App\Models\StatusLayanan::findOrFail($id);
        return view('status-layanan.edit', compact('setting', 'status_layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_status' => 'required|max:100'
        ], [
            'nama_status.required' => 'Nama status layanan harus diisi.',
            'nama_status.max' => 'Nama status layanan tidak boleh lebih dari 100 karakter.'
        ]);

        $status_layanan = \App\Models\StatusLayanan::findOrFail($id);
        $status_layanan->update($request->all());

        return back()->with('success', 'Status Layanan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $status_layanan = \App\Models\StatusLayanan::findOrFail($id);
        $status_layanan->delete();

        return back()->with('success', 'Status Layanan deleted successfully.');
    }
    /**
     * Import status layanan from an Excel file.
     */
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
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\StatusLayananImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export status layanan to an Excel file.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\StatusLayananExport, 'status-layanan.xlsx');
    }   
}