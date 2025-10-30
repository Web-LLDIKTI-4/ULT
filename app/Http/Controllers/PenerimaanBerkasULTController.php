<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerimaanBerkasULTController extends Controller
{
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::all();
        $penerimaanBerkasULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian']);
        $penerimaanBerkasULT = $penerimaanBerkasULT->where('dokumen', 'YA')
            ->whereHas('jenis_layanan', function ($query) {
                $query->whereNotIn('nama_layanan', ['Penyerahan Surat Keluar']);
            })
            ->orderByDesc('created_at')->get();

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

    public function updateStatusPenerimaanBerkasULT(Request $request, string $id)
    {
        try {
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

            // Check if AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status penerimaan berkas berhasil diperbarui.',
                    'data' => [
                        'id' => $penerimaanBerkasULT->id,
                        'status_penerimaan_berkas' => $penerimaanBerkasULT->status_penerimaan_berkas,
                        'tanggal_diterima' => $penerimaanBerkasULT->tanggal_diterima
                            ? \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima)->translatedFormat('d F Y, H:i')
                            : null,
                    ],
                ]);
            }

            return back()->with('success', 'Status penerimaan berkas berhasil diperbarui.');

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui status: '.$e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Gagal memperbarui status: '.$e->getMessage());
        }
    }

    public function updateSignPegawai(Request $request, string $id)
    {
        $request->validate([
            'tanda_tangan_pegawai' => 'required',
        ], [
            'tanda_tangan_pegawai.required' => 'Tanda tangan pegawai wajib diisi.',
        ]);

        $berkasULT = \App\Models\LayananULT::findOrFail($id);
        $berkasULT->update([
            'tanda_tangan_pegawai' => $request->tanda_tangan_pegawai,
            'tanggal_diterima_pegawai' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pegawai berhasil menandatangani.');
    }
}
