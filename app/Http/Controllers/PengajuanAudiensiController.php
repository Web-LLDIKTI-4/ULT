<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewNotification; // Import event baru

class PengajuanAudiensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $query = \App\Models\PengajuanAudiensi::with('user')
            ->whereNotIn('status', ['approved']); 

        $pengajuan = $query->orderBy('created_at', 'desc')->get();

        return view('pengajuan.index', compact('pengajuan'));
    }

    public function rekapPengajuan(Request $request) {
        $query = \App\Models\PengajuanAudiensi::with('user')
            ->where('status', '=', 'approved'); 

        $pengajuan = $query->orderBy('created_at', 'desc')->get();

        return view('pengajuan.rekapitulasi.index', compact('pengajuan'));
    }

    public function showPengajuan ($id)
    {
        $pengajuan = \App\Models\PengajuanAudiensi::with('user')->findOrFail($id);
        return view('pengajuan.show', compact('pengajuan'));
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
            'status' => 'required',
            'pelaksanaan' => 'required_if:status,approved|in:luring,daring',
            'tanggal' => 'required_if:status,approved|date',
            'tempat_pertemuan' => 'required_if:pelaksanaan,luring|max:100',
            'link_meeting' => 'required_if:pelaksanaan,daring',
            'catatan' => 'required_if:status,declined',
        ];

        $messages = [
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'tanggal.required' => 'Tanggal rencana pertemuan harus diisi.',
            'pelaksanaan.required_if' => 'Pelaksanaan harus dipilih jika status disetujui.',
            'pelaksanaan.in' => 'Pelaksanaan tidak valid.',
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

        // Kirim notifikasi ke user
        if ($request->status === 'approved') {
            $title = 'Pengajuan Audiensi Anda Disetujui';
            $message = "Pengajuan audiensi Anda terkait '{$pengajuan->perihal}' telah disetujui.";
        } else {
            $title = 'Pengajuan Audiensi Anda Ditolak';
            $message = "Pengajuan audiensi Anda terkait '{$pengajuan->perihal}' ditolak.";
        }

        NewNotification::dispatch(
            $pengajuan->userid,
            '/pengusul/history/' . $pengajuan->id, // Route ke detail pengajuan
            $title,
            $message
        );

        return redirect()->route('pengajuan.rekapitulasi')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function pembatalan(Request $request, string $id)
    {
        $request->validate([
            'catatan_pembatalan' => 'required|max:255',
        ], [
            'catatan_pembatalan.required' => 'Catatan pembatalan tidak boleh kosong.',
            'catatan_pembatalan.max' => 'Catatan pembatalan tidak boleh lebih dari 255 karakter.',
        ]);

        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        $pengajuan->update([
            'status' => 'canceled',
            'catatan' => $request->catatan_pembatalan
        ]);

        // Kirim notifikasi ke user
        $title = 'Pengajuan Audiensi Anda Dibatalkan';
        $message = "Pengajuan audiensi Anda terkait '{$pengajuan->perihal}' telah dibatalkan.";

        NewNotification::dispatch(
            $pengajuan->userid,
            '/pengusul/history/' . $pengajuan->id, // Route ke detail pengajuan
            $title,
            $message
        );

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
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
        $isAjax = $request->ajax() || $request->wantsJson() || $request->expectsJson();

        $validator = \Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa file Excel atau CSV.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()->all(),
                ], 422);
            }
            return back()->withInput()->withErrors($validator);
        }

        try {
            $import = new \App\Imports\PengajuanImport(auth()->id());
            \App\Services\XlsxNormalizer::normalize($request->file('file'));
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));

            $message = "File berhasil diimpor. Total: {$import->getImportedCount()} baris.";

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported_count' => $import->getImportedCount(),
                ]);
            }

            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            \Log::error('Import pengajuan error: '.$e->getMessage());

            $errorMessage = $e->getMessage();
            $errors = [];
            
            if (strpos($errorMessage, "Terjadi kesalahan import:") === 0) {
                $lines = explode("\n", $errorMessage);
                array_shift($lines);
                $errors = array_filter($lines);
            } else {
                $errors = [$errorMessage];
            }

            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal',
                    'errors' => $errors,
                ], 422);
            }

            return back()->withInput()->with('errors', $errors)->with('error', 'Import gagal. Lihat detail error di bawah.');
        }
    }

    /**
     * Export pengajuan data to Excel.
     */
    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['query', 'ids']);
            $filename = 'pengajuan_audiensi_' . date('Y-m-d-His') . '.xlsx';
            
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PengajuanExport($filters, auth()->user()),
                $filename
            );
            
        } catch (\Exception $e) {
            \Log::error('Export error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Export gagal: ' . $e->getMessage());
        }
    }
}
