<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerimaanBerkasULTController extends Controller
{
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::all();
        $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian']);
        $layananULT = $layananULT->where('dokumen', 'YA')->orderByDesc('created_at')->get();

        return view('layanan-ult.index', compact('layananULT', 'jenis_layanan'));
    }

    public function show(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian'])->findOrFail($id);
        $logs = \App\Models\LogLayananULT::where('layananultid', $layananULT->id)
            ->orderByDesc('created_at')
            ->get();

        return view('layanan-ult.show', compact('layananULT', 'logs'));
    }

    public function updateStatusPenerimaanBerkasULT(string $id)
    {
        $layananULT = \App\Models\LayananULT::findOrFail($id);

        if ($layananULT->status_penerimaan_berkas === 'Belum Diterima') {
            $layananULT->update([
                'status_penerimaan_berkas' => 'Sudah Diterima',
                'tanggal_diterima' => now('Asia/Jakarta'),
            ]);
        } else {
            $layananULT->update([
                'status_penerimaan_berkas' => 'Belum Diterima',
                'tanggal_diterima' => null,
            ]);
        }

        // Create log entry
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'status penerimaan berkas telah diperbarui oleh '.auth()->user()->name.'.',
        ]);

        return back()->with('success', 'Status penerimaan berkas berhasil diperbarui.');
    }
}
