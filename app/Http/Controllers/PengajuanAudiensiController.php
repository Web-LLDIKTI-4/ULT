<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengajuanAudiensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $setting = \App\Models\Settings::first();

        $query = \App\Models\PengajuanAudiensi::with('user');
        if (request('query')) {
            $query->where(function($q) {
                $q->where('perihal', 'like', "%{request('query')}%")
                  ->orWhere('deskripsi', 'like', "%{request('query')}%");
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('sort')) {
            $query->orderBy('created_at', request('sort') === 'newer' ? 'desc' : 'asc');
        }

        $pengajuan = $query->paginate(request('limit', 5));

        return view('pengajuan.index', compact('setting', 'pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $setting = \App\Models\Settings::first();
        $pengajuan = \App\Models\PengajuanAudiensi::with('user')->findOrFail($id);
        return view('pengajuan.edit', compact('setting', 'pengajuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'waktu_pertemuan_mulai' => 'required|date',
            'waktu_pertemuan_selesai' => 'required|date',
            'status' => 'required',
            'catatan' => 'string|max:255',
            'tempat_pertemuan' => 'string|max:100',
            'link_meeting' => 
                $request->input('pelaksanaan') === 'daring' && $request->input('status') === 'approved' ? 
                    'required|url' 
                    : 
                    'nullable|url',
        ];

        $messages = [
            'waktu_pertemuan_mulai.required' => 'Waktu mulai pertemuan harus diisi.',
            'waktu_pertemuan_selesai.required' => 'Waktu selesai pertemuan harus diisi.',
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
            'catatan.max' => 'Catatan tidak boleh lebih dari 255 karakter.',
            'tempat_pertemuan.string' => 'Tempat pertemuan harus berupa teks.',
            'tempat_pertemuan.max' => 'Tempat pertemuan tidak boleh lebih dari 100 karakter.',
            'link_meeting.required' => 'Link meeting harus diisi jika tempat pertemuan daring dipilih.',
            'link_meeting.url' => 'Link meeting harus berupa URL yang valid.',
        ];

        $request->validate($rules, $messages);
        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        $pengajuan->update($request->only('waktu_pertemuan_mulai', 'waktu_pertemuan_selesai', 'tempat_pertemuan', 'status', 'catatan', 'link_meeting'));

        return back()->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        $pengajuan->delete();

        return back()->with('success', 'Pengajuan berhasil dihapus.');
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
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\PengajuanImport, $request->file('file'));

        return back()->with('success', 'File berhasil diimpor.');
    }

    /**
     * Export pengajuan data to Excel.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PengajuanExport, 'pengajuan.xlsx');
    }   
}
