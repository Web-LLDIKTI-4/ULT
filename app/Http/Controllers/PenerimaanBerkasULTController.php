<?php

namespace App\Http\Controllers;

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

        $currentYear = now()->year;
        $oldestYear = (int) (LayananULT::query()
            ->where('dokumen', 'YA')
            ->whereNotNull('tanggal')
            ->selectRaw('MIN(YEAR(tanggal)) as oldest_year')
            ->value('oldest_year') ?? $currentYear);

        if ($oldestYear < 1 || $oldestYear > $currentYear) {
            $oldestYear = $currentYear;
        }

        $tahun_options = collect(range($currentYear, $oldestYear))->mapWithKeys(function ($year) {
            if ($year == now()->year) {
                return [$year => ['display' => $year, 'value' => $year]];
            }
            return [$year => ['display' => $year, 'value' => $year]];
        })->toArray();

        // Pastikan urutan dropdown: tahun terbaru paling atas
        krsort($tahun_options, SORT_NUMERIC);

        return view('penerimaan-berkas-ult.index', compact('tujuanPenerimaBerkas', 'setting', 'tahun_options', 'currentYear'));
    }

    /**
     * Get data for DataTables (Yajra)
     */
    public function getData(Request $request)
    {
        $query = $this->getPenerimaanBerkasQuery();

        // Filter berdasarkan tahun (dropdown Periode, kolom index 4 = Tanggal)
        $selectedYear = $request->input('filter_col_4') ?? $request->input('tahun');
        if (is_numeric($selectedYear) && (int) $selectedYear > 0) {
            $query->whereYear('tanggal', (int) $selectedYear);
        }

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
            // Pencarian tanggal toleran (nama bulan ID/EN, dd/mm/yyyy, yyyy-mm-dd, dsb)
            ->filterColumn('tanggal', function ($q, $keyword) {
                $keyword = trim($keyword);
                if ($keyword === '') {
                    return;
                }

                $bulanMap = [
                    'januari' => '01', 'jan' => '01', 'january' => '01',
                    'februari' => '02', 'feb' => '02', 'february' => '02',
                    'maret' => '03', 'mar' => '03', 'march' => '03',
                    'april' => '04', 'apr' => '04',
                    'mei' => '05', 'may' => '05',
                    'juni' => '06', 'jun' => '06', 'june' => '06',
                    'juli' => '07', 'jul' => '07', 'july' => '07',
                    'agustus' => '08', 'agu' => '08', 'ags' => '08', 'aug' => '08', 'august' => '08',
                    'september' => '09', 'sep' => '09', 'sept' => '09',
                    'oktober' => '10', 'okt' => '10', 'oct' => '10', 'october' => '10',
                    'november' => '11', 'nov' => '11',
                    'desember' => '12', 'des' => '12', 'dec' => '12', 'december' => '12',
                ];

                $kwLower = mb_strtolower($keyword);
                $kwNorm = preg_replace('/[\/\-\.,]+/', ' ', $kwLower);
                $kwNorm = preg_replace('/\s+/', ' ', trim($kwNorm));
                $parts = $kwNorm === '' ? [] : explode(' ', $kwNorm);

                $normalized = array_map(function ($p) use ($bulanMap) {
                    return $bulanMap[$p] ?? $p;
                }, $parts);

                $q->where(function ($sub) use ($keyword, $normalized, $parts, $bulanMap) {
                    $sub->whereRaw('CAST(layanan_ult.tanggal AS CHAR) LIKE ?', ["%{$keyword}%"]);

                    $angka = array_values(array_filter($normalized, fn ($v) => ctype_digit($v)));

                    if (count($angka) >= 3) {
                        $a = $angka[0]; $b = $angka[1]; $c = $angka[2];
                        $candidates = [];
                        if (strlen($a) === 4) {
                            $candidates[] = sprintf('%04d-%02d-%02d', $a, $b, $c);
                        }
                        if (strlen($c) === 4) {
                            $candidates[] = sprintf('%04d-%02d-%02d', $c, $b, $a);
                            $candidates[] = sprintf('%04d-%02d-%02d', $c, $a, $b);
                        }
                        foreach (array_unique($candidates) as $d) {
                            $sub->orWhereDate('layanan_ult.tanggal', $d);
                        }
                    }

                    if (count($angka) >= 2) {
                        [$x, $y] = [$angka[0], $angka[1]];
                        if (strlen($y) === 4 && (int) $x >= 1 && (int) $x <= 12) {
                            $sub->orWhereRaw('YEAR(layanan_ult.tanggal) = ? AND MONTH(layanan_ult.tanggal) = ?', [$y, (int) $x]);
                        }
                        if (strlen($x) === 4 && (int) $y >= 1 && (int) $y <= 12) {
                            $sub->orWhereRaw('YEAR(layanan_ult.tanggal) = ? AND MONTH(layanan_ult.tanggal) = ?', [$x, (int) $y]);
                        }
                    }

                    if (count($angka) === 1) {
                        $n = $angka[0];
                        if (strlen($n) === 4) {
                            $sub->orWhereRaw('YEAR(layanan_ult.tanggal) = ?', [$n]);
                        } elseif ((int) $n >= 1 && (int) $n <= 12) {
                            $sub->orWhereRaw('MONTH(layanan_ult.tanggal) = ?', [(int) $n]);
                        } elseif ((int) $n >= 1 && (int) $n <= 31) {
                            $sub->orWhereRaw('DAY(layanan_ult.tanggal) = ?', [(int) $n]);
                        }
                    }

                    foreach ($parts as $p) {
                        if (isset($bulanMap[$p])) {
                            $sub->orWhereRaw('MONTH(layanan_ult.tanggal) = ?', [(int) $bulanMap[$p]]);
                        }
                    }
                });
            })
            ->rawColumns(['tanda_terima', 'tanggal_diterima_display', 'action'])
            ->smart(true)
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
            'namapenerimaid' => $request->nama_penerima_berkas,
            'tanda_tangan_pegawai' => $request->tanda_tangan_pegawai,
            'tanggal_diterima_pegawai' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pegawai berhasil menandatangani.');
    }
}
