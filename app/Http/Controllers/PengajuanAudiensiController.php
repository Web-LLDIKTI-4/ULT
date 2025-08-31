<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengajuanAudiensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $query = \App\Models\PengajuanAudiensi::with('user')
            ->where('status', '!=', 'approved'); // tampilkan data selain status approved

        if (request('query')) {
            $query->where(function($q) {
                $q->where('perihal', 'like', '%' . request('query') . '%')
                  ->orWhere('deskripsi', 'like', '%' . request('query') . '%');
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('sort')) {
            $query->orderBy('created_at', request('sort') === 'newer' ? 'desc' : 'asc');
        }

        $pengajuan = $query->paginate(request('limit', 5));

        return view('pengajuan.index', compact('pengajuan'));
    }

    public function rekapPengajuan() {
        $query = \App\Models\PengajuanAudiensi::with('user')
            ->where('status', '=', 'approved'); // tampilkan data dengan status approved

        if (request('query')) {
            $query->where(function($q) {
                $q->where('perihal', 'like', '%' . request('query') . '%')
                  ->orWhere('deskripsi', 'like', '%' . request('query') . '%');
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('sort')) {
            $query->orderBy('created_at', request('sort') === 'newer' ? 'desc' : 'asc');
        }

        $pengajuan = $query->paginate(request('limit', 5));

        return view('pengajuan.rekapitulasi.index', compact('pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengajuan = \App\Models\PengajuanAudiensi::with('user')->findOrFail($id);
        return view('pengajuan.edit', compact('pengajuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'tanggal' => 'required|date',
            'status' => 'required',
            'catatan' => 'required_if:status,declined',
            'tempat_pertemuan' => 'required_if:pelaksanaan,luring|max:100',
            'link_meeting' => 'required_if:pelaksanaan,daring',
        ];

        $messages = [
            'waktu_pertemuan_mulai.required' => 'Waktu mulai pertemuan harus diisi.',
            'waktu_pertemuan_selesai.required' => 'Waktu selesai pertemuan harus diisi.',
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'catatan.required_if' => 'Catatan harus diisi jika status ditolak.',
            'catatan.max' => 'Catatan tidak boleh lebih dari 255 karakter.',
            'tempat_pertemuan.max' => 'Tempat pertemuan tidak boleh lebih dari 100 karakter.',
            'tempat_pertemuan.required_if' => 'Tempat pertemuan harus diisi jika pelaksanaan luring.',
            'link_meeting.url' => 'Link meeting harus berupa URL yang valid.',
            'link_meeting.required_if' => 'Link meeting harus diisi jika pelaksanaan daring.',
        ];

        $request->validate($rules, $messages);
        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        
        if ($request->pelaksanaan === 'luring') {
            $request->merge(['link_meeting' => null, 'tempat_pertemuan' => $request->tempat_pertemuan]);
        }
        
        if ($request->pelaksanaan === 'daring') {
            $request->merge(['tempat_pertemuan' => null, 'link_meeting' => $request->link_meeting]);
        }

        if ($request->status === 'approved') {
            $request->merge(['catatan' => null]);
        }

        if ($request->status === 'declined') {
            $request->merge(['link_meeting' => null, 'tempat_pertemuan' => null]);
        }

        $pengajuan->update($request->only('tanggal', 'pelaksanaan', 'tempat_pertemuan', 'status', 'catatan', 'link_meeting'));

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
