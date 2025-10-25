<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerimaanBerkasULTController extends Controller
{
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::all();
        $penerimaanBerkasULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian']);
        $penerimaanBerkasULT = $penerimaanBerkasULT->where('dokumen', 'YA')->orderByDesc('created_at')->get();

        return view('penerimaan-berkas-ult.index', compact('penerimaanBerkasULT', 'jenis_layanan'));
    }

    public function show(string $id)
    {
        $penerimaanBerkasULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian'])->findOrFail($id);
        $logs = \App\Models\LogLayananULT::where('layananultid', $penerimaanBerkasULT->id)
            ->orderByDesc('created_at')
            ->get();

        return view('penerimaan-berkas-ult.show', compact('penerimaanBerkasULT', 'logs'));
    }

    public function updateStatusPenerimaanBerkasULT(string $id)
    {
        $penerimaanBerkasULT = \App\Models\LayananULT::findOrFail($id);

        if ($penerimaanBerkasULT->status_penerimaan_berkas === 'Belum Diterima') {
            $penerimaanBerkasULT->update([
                'status_penerimaan_berkas' => 'Sudah Diterima',
                'tanggal_diterima' => now('Asia/Jakarta'),
            ]);
        } else {
            $penerimaanBerkasULT->update([
                'status_penerimaan_berkas' => 'Belum Diterima',
                'tanggal_diterima' => null,
            ]);
        }

        // Create log entry
        \App\Models\LogLayananULT::create([
            'layananultid' => $penerimaanBerkasULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'status penerimaan berkas telah diperbarui oleh '.auth()->user()->name.'.',
        ]);

        return back()->with('success', 'Status penerimaan berkas berhasil diperbarui.');
    }
}
