<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\LayananULT;
use App\Models\LogLayananULT;
use App\Models\TujuanPenerimaBerkas;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenerimaanBerkasULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tujuanPenerimaBerkas = TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();
        $penerimaanBerkasULT = $this->getPenerimaanBerkasQuery()->get();
        return view('penerimaan-berkas-ult.index', compact('penerimaanBerkasULT', 'tujuanPenerimaBerkas'));
    }

    /**
     * Get query for penerimaan berkas ULT
     */
    private function getPenerimaanBerkasQuery()
    {
        return LayananULT::with([
            'jenis_layanan',
            'klasifikasi_layanan',
            'tim_kerja',
            'kategori_tamu',
            'file_penyelesaian',
        ])
            ->where('dokumen', 'YA')
            ->whereHas('jenis_layanan', function ($query) {
                $query->whereNotIn('nama_layanan', ['Penyerahan Surat Keluar']);
            })
            ->orderByDesc('created_at');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $penerimaanBerkasULT = LayananULT::with([
            'jenis_layanan',
            'klasifikasi_layanan',
            'tim_kerja',
            'kategori_tamu',
            'file_penyelesaian',
            'log_layanan_ult',
            'tanda_terima',
        ])
            ->findOrFail($id);

        $logs = LogLayananULT::where('layananultid', $penerimaanBerkasULT->id)
            ->orderByDesc('created_at')
            ->get();

        return view('penerimaan-berkas-ult.show', compact('penerimaanBerkasULT', 'logs'));
    }

    /**
     * Update status penerimaan berkas ULT
     */
    public function updateStatusPenerimaanBerkasULT(Request $request, string $id): JsonResponse|RedirectResponse
    {
        try {
            $penerimaanBerkasULT = LayananULT::findOrFail($id);

            $this->toggleStatusPenerimaanBerkas($penerimaanBerkasULT);
            $this->createActivityLog($penerimaanBerkasULT);

            return $this->handleResponse(
                $request,
                true,
                'Status penerimaan berkas berhasil diperbarui.',
                $penerimaanBerkasULT,
                200
            );

        } catch (\Exception $e) {
            return $this->handleResponse(
                $request,
                false,
                'Gagal memperbarui status: '.$e->getMessage(),
                null,
                500
            );
        }
    }

    /**
     * Toggle status penerimaan berkas
     */
    private function toggleStatusPenerimaanBerkas(LayananULT $penerimaanBerkasULT): void
    {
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
    }

    /**
     * Create activity log for status update
     */
    private function createActivityLog(LayananULT $penerimaanBerkasULT): void
    {
        LogLayananULT::create([
            'layananultid' => $penerimaanBerkasULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'status penerimaan berkas telah diperbarui oleh '.auth()->user()->name.'.',
        ]);
    }

    /**
     * Handle unified response for AJAX and traditional requests
     */
    private function handleResponse(
        Request $request,
        bool $success,
        string $message,
        ?LayananULT $penerimaanBerkasULT = null,
        int $statusCode = 200
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson() || $request->ajax()) {
            $response = [
                'success' => $success,
                'message' => $message,
            ];

            if ($penerimaanBerkasULT) {
                $response['data'] = [
                    'id' => $penerimaanBerkasULT->id,
                    'status_penerimaan_berkas' => $penerimaanBerkasULT->status_penerimaan_berkas,
                    'tanggal_diterima' => $penerimaanBerkasULT->tanggal_diterima
                        ? Carbon::parse($penerimaanBerkasULT->tanggal_diterima)->translatedFormat('d F Y, H:i')
                        : null,
                ];
            }

            return response()->json($response, $statusCode);
        }

        $flashType = $success ? 'success' : 'error';

        return back()->with($flashType, $message);
    }

    /**
     * Update signature pegawai
     */
    public function updateSignPegawai(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nama_penerima_berkas' => 'required',
            'tanda_tangan_pegawai' => 'required',
        ], [
            'nama_penerima_berkas.required' => 'Nama penerima berkas wajib diisi.',
            'tanda_tangan_pegawai.required' => 'Tanda tangan pegawai wajib diisi.',
        ]);

        $berkasULT = LayananULT::findOrFail($id);
        $berkasULT->update([
            'nama_penerima_berkas' => $request->nama_penerima_berkas,
            'tanda_tangan_pegawai' => $request->tanda_tangan_pegawai,
            'tanggal_diterima_pegawai' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pegawai berhasil menandatangani.');
    }
}
