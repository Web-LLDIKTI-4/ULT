<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SekretarisController extends Controller
{
    public function rekapAudiensi()
    {
        if (in_array(auth()->user()->roleid, [1])) {
            $rekap = \App\Models\RekapitulasiAudiensi::with('user')->get();
        } else {
            $rekap = auth()->user()->rekap_audiensi()->with('user')->get();
        }

        return view('sekretaris.rekapitulasi-audiensi.index', compact('rekap'));
    }

    public function showRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::with('user')->findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('error', 'Anda tidak memiliki izin untuk melihat data ini.');
        }

        return view('sekretaris.rekapitulasi-audiensi.detail', compact('rekap'));
    }

    public function createRekapAudiensi()
    {
        return view('sekretaris.rekapitulasi-audiensi.create');
    }

    public function storeRekapAudiensi(Request $request)
    {
        $request->validate([
            'nama_tamu' => 'required|string|max:255',
            'asal_tamu' => 'required|string|max:255',
            'kontak' => 'required|string|max:100',
            'tanggal_audiensi' => 'required|date',
            'hasil' => 'required|string',
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'asal_tamu.required' => 'Asal tamu wajib diisi.',
            'kontak.required' => 'Kontak tamu wajib diisi.',
            'tanggal_audiensi.required' => 'Tanggal Audiensi wajib diisi.',
            'tanggal_audiensi.date' => 'Format Tanggal Audiensi tidak valid.',
            'hasil.required' => 'Hasil wajib diisi.',
            'hasil.string' => 'Hasil harus berupa teks.',
        ]);

        $data = $request->only([
            'nama_tamu',
            'asal_tamu',
            'kontak',
            'tanggal_audiensi',
            'hasil',
            'catatan',
        ]);

        $data['userid'] = auth()->id();

        \App\Models\RekapitulasiAudiensi::create($data);

        return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('success', 'Data audiensi berhasil ditambahkan.');
    }

    public function editRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('error', 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        return view('sekretaris.rekapitulasi-audiensi.edit', compact('rekap'));
    }

    public function updateRekapAudiensi(Request $request, $id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('error', 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        $request->validate([
            'nama_tamu' => 'required|string|max:255',
            'asal_tamu' => 'required|string|max:255',
            'kontak' => 'required|string|max:100',
            'tanggal_audiensi' => 'required|date',
            'hasil' => 'required|string',
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'asal_tamu.required' => 'Asal tamu wajib diisi.',
            'kontak.required' => 'Kontak tamu wajib diisi.',
            'tanggal_audiensi.required' => 'Tanggal Audiensi wajib diisi.',
            'tanggal_audiensi.date' => 'Format Tanggal Audiensi tidak valid.',
            'hasil.required' => 'Hasil wajib diisi.',
            'hasil.string' => 'Hasil harus berupa teks.',
        ]);

        $data = $request->only([
            'nama_tamu',
            'asal_tamu',
            'kontak',
            'tanggal_audiensi',
            'hasil',
            'catatan',
        ]);

        $rekap->update($data);

        return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('success', 'Data audiensi berhasil diperbarui.');
    }

    public function destroyRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('error', 'Anda tidak memiliki izin untuk menghapus data ini.');
        }

        $rekap->delete();

        return redirect()->route('sekretaris.rekapitulasi-audiensi')->with('success', 'Data audiensi berhasil dihapus.');
    }

    public function importRekapAudiensi(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'File wajib diunggah.',
            'file.mimes' => 'Format file harus berupa xlsx, xls, atau csv.',
            'file.max' => 'Ukuran file maksimal 2MB.',
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\RekapitulasiAudiensiImport, $request->file('file'));
            $rekap = \App\Models\RekapitulasiAudiensi::with('user')->get();

            return response()->json([
                'success' => true,
                'message' => 'Data audiensi berhasil diimpor.',
                'rekap' => $rekap,
            ]);
        } catch (\Exception $e) {
            $errorDetail = $e->getMessage();
            return response()->json([
                'success' => false,
                'message' => $errorDetail,
            ], 422);
        }
    }

    public function exportRekapAudiensi(Request $request)
    {
        $filters = $request->only(['query']);

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\RekapitulasiAudiensiExport(auth()->user(), $filters), 'rekapitulasi_audiensi.xlsx');
    }
}
