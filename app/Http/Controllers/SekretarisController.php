<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SekretarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();
        $pengajuan = \App\Models\PengajuanAudiensi::all();
        return view('sekretaris.index', compact('setting', 'pengajuan'));
    }

    public function showAll()
    {
        $setting = \App\Models\Settings::first();

        $query = request()->query('query');
        $limit = request()->query('limit', 10);

        $pengajuan = \App\Models\PengajuanAudiensi::with('user')
            ->where(function ($q) use ($query) {
            $q->where('perihal', 'like', "%{$query}%")
              ->orWhereHas('user', function ($q2) use ($query) {
                  $q2->where('name', 'like', "%{$query}%");
              });
            })
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'declined')")
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
        return view('sekretaris.data-pengajuan.index', compact('setting', 'pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $setting = \App\Models\Settings::first();
        $pengajuan = \App\Models\PengajuanAudiensi::with('user')->findOrFail($id);
        return view('sekretaris.data-pengajuan.detail', compact('setting', 'pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'tempat_pertemuan' => 'string|max:100',
            'status' => 'required',
            'catatan' => 'string|max:255',
        ];

        $messages = [
            'tempat_pertemuan.string' => 'Tempat pertemuan harus berupa teks.',
            'tempat_pertemuan.max' => 'Tempat pertemuan tidak boleh lebih dari 100 karakter.',
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
            'catatan.max' => 'Catatan tidak boleh lebih dari 255 karakter.',
        ];

        $request->validate($rules, $messages);
        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        $pengajuan->update($request->only('tempat_pertemuan', 'status', 'catatan'));

        return back()->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Import pengajuan data from Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa file Excel atau CSV.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        // Proses import file
        Excel::import(new \App\Imports\PengajuanImport, $request->file('file'));

        return back()->with('success', 'Data pengajuan berhasil diimpor.');
    }

    /**
     * Export pengajuan data to Excel.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PengajuanExport, 'pengajuan.xlsx');
    }   
}
