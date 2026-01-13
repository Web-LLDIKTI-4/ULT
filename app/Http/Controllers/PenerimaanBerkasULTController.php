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
use Yajra\DataTables\Facades\DataTables;

class PenerimaanBerkasULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tujuanPenerimaBerkas = TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();
        $setting = \App\Models\Settings::first();
        return view('penerimaan-berkas-ult.index', compact('tujuanPenerimaBerkas', 'setting'));
    }

    /**
     * Get data for DataTables (Yajra)
     */
    public function getData(Request $request)
    {
        $query = $this->getPenerimaanBerkasQuery();

        // Order by created_at descending (newest first) by default
        $query->orderByDesc('created_at');
        
        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('nama', function ($row) {
                return $row->nama ?? '-';
            })
            ->editColumn('asal', function ($row) {
                return $row->asal ?? '-';
            })
            ->editColumn('klasifikasi_layanan', function ($row) {
                if ($row->klasifikasi_layanan && $row->klasifikasi_layanan->count() > 0) {
                    return $row->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
                }
                return '-';
            })
            ->editColumn('tanggal', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y');
            })
            ->addColumn('tanda_terima', function ($row) {
                if ($row->dokumen === 'YA') {
                    return '<button type="button" 
                                class="btn btn-sm btn-secondary" 
                                onclick="showQRModal('.$row->id.')"
                                title="Lihat QR Code">
                                <i class="ti ti-qrcode"></i>
                            </button>';
                } else {
                    return '<button type="button" 
                                class="btn btn-sm btn-outline-danger" 
                                data-bs-toggle="tooltip" 
                                title="Dokumen tidak tersedia">
                                <i class="ti ti-alert-triangle"></i>
                            </button>';
                }
            })
            ->addColumn('nama_berkas', function ($row) {
                return $row->tanda_terima->nama_berkas ?? '';
            })
            ->addColumn('tanggal_diterima_display', function ($row) {
                $html = '';
                if ($row->tanggal_diterima) {
                    $html .= '<b><i>Diterima Operator Persuratan :</i></b> <br />';
                    $html .= \Carbon\Carbon::parse($row->tanggal_diterima)->translatedFormat('d F Y, H:i').' WIB';
                }
                if ($row->tanggal_diterima_pegawai) {
                    if ($row->tanggal_diterima) {
                        $html .= '<br />';
                    }
                    $html .= '<b><i>Diterima Pegawai YBS : </i></b> <br />';
                    $html .= \Carbon\Carbon::parse($row->tanggal_diterima_pegawai)->translatedFormat('d F Y, H:i').' WIB';
                }
                return $html;
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'penerimaan-berkas-ult',
                    'accessName' => 'manage-penerimaan-berkas-ult',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->filterColumn('nama', function ($query, $keyword) {
                $query->where('nama', 'like', "%{$keyword}%");
            })
            ->filterColumn('asal', function ($query, $keyword) {
                $query->where('asal', 'like', "%{$keyword}%");
            })
            ->filterColumn('klasifikasi_layanan', function ($query, $keyword) {
                $query->whereHas('klasifikasi_layanan', function ($q) use ($keyword) {
                    $q->where('nama_klasifikasi', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('nama_berkas', function ($query, $keyword) {
                $query->whereHas('tanda_terima', function ($q) use ($keyword) {
                    $q->where('nama_berkas', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['tanda_terima', 'tanggal_diterima_display', 'action'])
            ->smart(false)
            ->make(true);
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
