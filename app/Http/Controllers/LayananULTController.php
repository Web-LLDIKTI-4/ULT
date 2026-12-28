<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MenampilkanBerkas;
use App\Models\PergururanTinggi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // added for ZIP import
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;
use Illuminate\Support\Facades\Auth;

class LayananULTController extends Controller
{
    use MenampilkanBerkas;

    /** Jenis layanan konsultasi: tanpa penerimaan/penyerahan berkas */
    private const JENIS_KONSULTASI = ['2', '5', '6'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::orderBy('nama_layanan')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $setting = \App\Models\Settings::first();

        $currentYear = now()->year;
        $oldestYear = (int) (\App\Models\LayananULT::query()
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

        return view('layanan-ult.index', compact('jenis_layanan', 'klasifikasi_layanan', 'setting', 'tahun_options', 'currentYear'));
    }

    /**
     * Get data for DataTables (Yajra)
     */
    /**
     * Get data for DataTables (Yajra)
     */
    public function getData(Request $request)
    {
        // Log untuk debugging filter
        \Log::info('getData called with filters:', [
            'jenislayananid' => $request->input('jenislayananid'),
            'klasifikasilayananid' => $request->input('klasifikasilayananid'),
            'tahun' => $request->input('filter_col_5') ?? $request->input('tahun'),
            'search' => $request->input('search.value'),
        ]);

        $query = \App\Models\LayananULT::with([
            'jenis_layanan:id,nama_layanan',
            'klasifikasi_layanan',
            'standar_pelayanan',
            'tanda_terima:id,layananultid,nama_berkas',
        ])->select('layanan_ult.*');

        // Filter berdasarkan tahun (dari dropdown Periode)
        $selectedYear = $request->input('filter_col_5') ?? $request->input('tahun');
        if (is_numeric($selectedYear) && (int) $selectedYear > 0) {
            $query->whereYear('tanggal', (int) $selectedYear);
        }

        // Filter berdasarkan jenis layanan (dari dropdown)
        if ($request->filled('jenislayananid')) {
            $query->where('jenislayananid', $request->jenislayananid);
        }

        // Filter berdasarkan klasifikasi layanan (dari dropdown)
        if ($request->filled('klasifikasilayananid')) {
            $query->whereHas('klasifikasi_layanan', function ($q) use ($request) {
                $q->where('klasifikasi_layanan.id', $request->klasifikasilayananid);
            });
        }

        // Filter berdasarkan date range
        if ($request->filled('range')) {
            $range = explode(' to ', $request->range);
            if (count($range) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($range[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($range[1]))->endOfDay();
                $query->whereBetween('tanggal', [$startDate, $endDate]);
            }
        }

        // Order by tanggal descending (newest first) by default
        $query->orderByDesc('tanggal');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('jenis_layanan', function ($row) {
                return $row->jenis_layanan->nama_layanan ?? '-';
            })
            ->editColumn('klasifikasi_layanan', function ($row) {
                return $row->klasifikasi_label ?: '-';
            })
            ->editColumn('tanggal', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y, H:i').' WIB';
            })
            ->addColumn('tanda_terima', function ($row) {
                if ($row->dokumen === 'YA') {
                    $jenisLayananSlug = strtolower(str_replace(' ', '-', $row->jenis_layanan->nama_layanan ?? ''));
                    $btnClass = $jenisLayananSlug == 'penyerahan-surat-keluar' ? 'btn-success' : 'btn-secondary';

                    return '<button type="button" 
                                class="btn btn-sm '.$btnClass.'" 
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
                return $row->tanda_terima->nama_berkas ?? '-';
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'ult',
                    'modalDeleteTarget' => '#modalDataDeleteLayanan',
                    'accessName' => 'manage-ult',
                    'useDataAttribute' => true,
                ])->render();
            })
            // Filter columns untuk pencarian global
            ->filterColumn('nama', function ($q, $keyword) {
                $q->where('layanan_ult.nama', 'like', "%{$keyword}%");
            })
            ->filterColumn('asal', function ($q, $keyword) {
                $q->where('layanan_ult.asal', 'like', "%{$keyword}%");
            })
            ->filterColumn('jenis_layanan', function ($query, $keyword) {
                $query->whereHas('jenis_layanan', function ($q) use ($keyword) {
                    $q->where('nama_layanan', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('klasifikasi_layanan', function ($query, $keyword) {
                $query->cariKlasifikasi($keyword);
            })
            ->filterColumn('nama_berkas', function ($query, $keyword) {
                $query->whereHas('tanda_terima', function ($q) use ($keyword) {
                    $q->where('nama_berkas', 'like', "%{$keyword}%");
                });
            })
            // Pencarian tanggal toleran: dukung nama bulan Indonesia/Inggris,
            // format dd/mm/yyyy, dd-mm-yyyy, yyyy-mm-dd, atau hanya angka bulan/tahun.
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
            // Order columns
            ->orderColumn('jenis_layanan', function ($query, $order) {
                $query->leftJoin('jenis_layanan', 'layanan_ult.jenislayananid', '=', 'jenis_layanan.id')
                    ->orderBy('jenis_layanan.nama_layanan', $order);
            })
            ->orderColumn('tanggal', function ($query, $order) {
                $query->orderBy('layanan_ult.tanggal', $order);
            })
            ->rawColumns(['tanda_terima', 'action'])
            ->smart(true)
            ->make(true);
    }

    public function showQRCode($id)
    {
        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);

        return view('layanan-ult.qrcode-tampil-tanda-terima', compact('layananULT'));
    }

    /**
     * Show PDF preview of tanda terima
     */
    public function previewTandaTerima($id)
    {
        $tanda_terima = \App\Models\TandaTerima::with([
            'layananULT',
            'layananULT.user',
            'layananULT.klasifikasi_layanan',
            'layananULT.tim_kerja',
        ])->where('layananultid', $id)->first();

        if (! $tanda_terima) {
            abort(404, 'Tanda Terima tidak ditemukan.');
        }

        $image = null;
        $defaultStempel = null;

        // Ambil settings sekali saja
        $settings = \App\Models\Settings::first();

        $path = public_path('/images/default/Tut Wuri.png');
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $image = 'data:image/'.$type.';base64,'.base64_encode($data);
        }

        $stempelDefaultPath = public_path('/images/default/cap.png');
        if (file_exists($stempelDefaultPath)) {
            $type = pathinfo($stempelDefaultPath, PATHINFO_EXTENSION);
            $data = file_get_contents($stempelDefaultPath);
            $defaultStempel = 'data:image/'.$type.';base64,'.base64_encode($data);
        }

        // Pakai cap yang diunggah, atau cap default bila belum ada
        $stempelImage = $settings?->capStempelDataUri() ?? $defaultStempel;

        // Load signature font path
        $signatureFontPath = public_path('fonts/Signature.ttf');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('layanan-ult.tanda-terima', [
            'setting' => $settings,
            'tanda_terima' => $tanda_terima,
            'image' => $image,
            'defaultStempel' => $defaultStempel,
            'stempelImage' => $stempelImage,
            'signatureFontPath' => $signatureFontPath,
        ]);

        // Set font cache untuk DomPDF
        $pdf->getDomPDF()->getOptions()->set('fontCache', storage_path('fonts'));
        $pdf->getDomPDF()->getOptions()->set('isRemoteEnabled', true);

        // Return PDF for inline viewing instead of download
        return $pdf->stream('preview.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis_layanan = \App\Models\JenisLayanan::orderBy('nama_layanan')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $standar_pelayanan = \App\Models\StandarPelayanan::orderBy('nama')->get(['id', 'nama']);
        $perguruan_tinggi = $this->perguruanTinggiOptions();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();
        $petugas_penerima = \App\Models\TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();

        return view('layanan-ult.create', compact('status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_tamu', 'klasifikasi_layanan', 'standar_pelayanan', 'perguruan_tinggi', 'tim_kerja', 'petugas_penerima'));
    }

    /**
     * Jenis layanan konsultasi tidak memakai penerimaan/penyerahan berkas,
     * hanya select petugas penerima. Bersihkan input berkas sebelum validasi.
     */
    private function normalizeBerkasInput(Request $request): void
    {
        if (! in_array((string) $request->input('jenislayananid'), self::JENIS_KONSULTASI, true)) {
            return;
        }

        $request->merge([
            'dokumen' => 'TIDAK',
            'nama_berkas' => null,
            'jumlah_berkas' => null,
            'lampiran' => null,
            'kelengkapan' => null,
            'kekurangan' => null,
            'signature_otomatis_tamu' => null,
            'signature_otomatis_petugas' => null,
            'signature-tamu' => null,
            'signature-petugas' => null,
        ]);
    }

    /** PT tanpa kode tidak bisa dipilih karena yang disimpan adalah kode PT */
    private function perguruanTinggiOptions()
    {
        return PergururanTinggi::whereNotNull('kode_pt')
            ->where('kode_pt', '!=', '')
            ->orderBy('nama_pt')
            ->get(['kode_pt', 'nama_pt']);
    }

    /**
     * Pecah pilihan gabungan ("klasifikasi:1", "standar:2") menjadi dua daftar id.
     */
    private function normalizeKlasifikasiInput(Request $request): void
    {
        $pilihan = collect($request->input('pilihan_layanan'))->filter(fn ($v) => is_string($v))->unique();
        $ids = fn (string $prefix) => $pilihan
            ->filter(fn ($v) => str_starts_with($v, $prefix.':'))
            ->map(fn ($v) => Str::after($v, ':'))
            ->values()
            ->all();

        $request->merge([
            'klasifikasi_layanan' => $ids('klasifikasi'),
            'standar_pelayanan' => $ids('standar'),
        ]);
    }

    private function klasifikasiDanAsalRules(): array
    {
        return [
            'pilihan_layanan' => 'required|array|min:1',
            'pilihan_layanan.*' => ['string', 'regex:/^(klasifikasi|standar):[1-9]\d*$/D'],
            'klasifikasi_layanan.*' => 'exists:klasifikasi_layanan,id',
            'standar_pelayanan.*' => 'exists:standar_pelayanan,id',
            'jenis_asal' => 'required|in:internal,eksternal',
            'kode_pt' => ['exclude_unless:jenis_asal,internal', 'required', 'string', 'exists:perguruan_tinggi,kode_pt'],
            'asal' => ['exclude_unless:jenis_asal,eksternal', 'required', 'string', 'max:255'],
        ];
    }

    private function klasifikasiDanAsalMessages(): array
    {
        return [
            'pilihan_layanan.required' => 'Klasifikasi layanan atau standar pelayanan publik harus dipilih.',
            'pilihan_layanan.*.regex' => 'Pilihan klasifikasi layanan tidak valid.',
            'klasifikasi_layanan.*.exists' => 'Klasifikasi layanan tidak valid.',
            'standar_pelayanan.*.exists' => 'Standar pelayanan publik tidak valid.',
            'jenis_asal.required' => 'Asal tamu harus dipilih.',
            'jenis_asal.in' => 'Pilihan asal tamu tidak valid.',
            'kode_pt.required' => 'Perguruan tinggi harus dipilih.',
            'kode_pt.exists' => 'Perguruan tinggi tidak valid.',
            'asal.required' => 'Asal tamu harus diisi.',
            'asal.max' => 'Asal tamu tidak boleh lebih dari 255 karakter.',
        ];
    }

    /** Nama PT ikut disalin ke kolom asal agar daftar, export, dan tanda terima tetap terbaca */
    private function asalTamuData(Request $request): array
    {
        $isInternal = $request->jenis_asal === 'internal';

        return [
            'jenis_asal' => $request->jenis_asal,
            'kode_pt' => $isInternal ? $request->kode_pt : null,
            'asal' => $isInternal
                ? PergururanTinggi::where('kode_pt', $request->kode_pt)->value('nama_pt')
                : $request->asal,
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->normalizeBerkasInput($request);
        $this->normalizeKlasifikasiInput($request);

        $request->validate([
            'jenislayananid' => 'required',
            'kategoritamuid' => 'required',
            ...$this->klasifikasiDanAsalRules(),
            'tim_kerja' => 'required',
            'tim_kerja.*' => 'exists:tim_kerja,id',
            'tanggal' => 'required',
            'nama' => 'required|max:100',
            'deskripsi_layanan' => 'required',

            'statustindaklanjutid' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required_if:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'file_penyelesaian_list.0' => 'required_if:sertakan_file_penyelesaian,YA',
            'file_penyelesaian_list.*' => 'mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,mp3,mp4,zip|max:10240',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'lampiran' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'petugas_penerima' => 'nullable|exists:tujuan_penerima_berkas,id',
            'signature-tamu' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->input('dokumen') === 'YA' && $request->input('signature_otomatis_tamu') !== 'YA';
                }),
            ],
            'signature-petugas' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->input('dokumen') === 'YA' && $request->input('signature_otomatis_petugas') !== 'YA';
                }),
            ],
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            ...$this->klasifikasiDanAsalMessages(),
            'tim_kerja.required' => 'Tim kerja harus dipilih.',
            'tim_kerja.*.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama tamu harus diisi.',
            'nama.max' => 'Nama tamu tidak boleh lebih dari 100 karakter.',
            'deskripsi_layanan.required' => 'Deskripsi layanan harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian harus diisi saat status pengaduan selesai.',

            'file_penyelesaian_list.0.required_if' => 'File penyelesaian harus diunggah.',
            'file_penyelesaian_list.*.mimes' => 'File penyelesaian harus berformat: jpg, jpeg, png, pdf, doc, docx, xlsx, mp3, mp4, zip.',
            'file_penyelesaian_list.*.max' => 'Ukuran file penyelesaian maksimal 10MB.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'nama_berkas.max' => 'Nama berkas maksimal 100 karakter.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'lampiran.required_if' => 'Lampiran harus diisi.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'petugas_penerima.exists' => 'Petugas penerima tidak valid.',
            'signature-tamu.required' => 'Tanda tangan tamu wajib diisi ketika mengajukan berkas.',
            'signature-petugas.required' => 'Tanda tangan petugas wajib diisi ketika mengajukan berkas.',
        ]);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        // Create main layanan record
        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'jenislayananid' => $request->jenislayananid,
            'kategoritamuid' => $request->kategoritamuid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            ...$this->asalTamuData($request),
            'deskripsi_layanan' => $request->deskripsi_layanan,

            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut,

            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string) $statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,

            'dokumen' => $dokumenFlag,
            'petugas_penerima' => $request->filled('petugas_penerima') ? $request->petugas_penerima : null,
            'signature_otomatis_tamu' => $request->input('signature_otomatis_tamu') ?? 'TIDAK',
            'signature_tamu' => $dokumenFlag === 'YA' ? $request->input('signature-tamu') : null,
            'signature_otomatis_petugas' => $request->input('signature_otomatis_petugas') ?? 'TIDAK',
            'signature_petugas' => $dokumenFlag === 'YA' ? $request->input('signature-petugas') : null,
        ]);

        // Attach klasifikasi layanan & standar pelayanan (many-to-many)
        $layananULT->klasifikasi_layanan()->attach($request->klasifikasi_layanan);
        $layananULT->standar_pelayanan()->attach($request->standar_pelayanan);

        // Attach tim kerja (many-to-many)
        if ($request->has('tim_kerja') && is_array($request->tim_kerja)) {
            $layananULT->tim_kerja()->attach($request->tim_kerja);
        }

        // Handle file uploads for penyelesaian
        if ($request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if ($file->isValid()) {
                    $layananULT->file_penyelesaian()->create(\App\Models\LayananUltFilePenyelesaian::simpanFile($file, $file->getClientOriginalName()));
                }
            }
        }

        // Handle TandaTerima creation
        if ($dokumenFlag === 'YA') {
            \App\Models\TandaTerima::create([
                'layananultid' => $layananULT->id,
                'nama_berkas' => $request->nama_berkas,
                'jumlah_berkas' => $request->jumlah_berkas,
                'lampiran' => $request->lampiran,
                'kelengkapan' => $request->kelengkapan,
                'kekurangan' => $request->kekurangan,
            ]);
        }

        // Create log entry
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'created',
            'description' => 'telah ditambahkan oleh '.auth()->user()->name.'.',
        ]);

        // Trigger notification if status pengaduan is set
        $klasifikasiNames = $layananULT->klasifikasi_label;
        $title = null;
        $message = null;

        if ($layananULT->statuspengaduanid == '1') {
            $title = 'Pengaduan Telah Dibuka';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($layananULT->statuspengaduanid == '2') {
            $title = 'Pengaduan Telah Ditutup';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($title && $message) {
            $users = \App\Models\User::whereIn('roleid', [1, 7])->get();
            foreach ($users as $user) {
                \App\Events\NewNotification::dispatch(
                    $user->id,
                    '/ult/'.$layananULT->id.'/show',
                    $title,
                    $message
                );
            }
        }

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Menambahkan Layanan ULT',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Menambahkan Layanan ULT: ID '.$layananULT->id.', Nama: '.$layananULT->nama,
        ]);

        return redirect()->route('ult.index')->with([
            'success' => 'Layanan ULT berhasil ditambahkan.',
            'skm_reminder' => $layananULT->nama,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'standar_pelayanan', 'tim_kerja', 'jenis_layanan', 'kategori_tamu', 'file_penyelesaian', 'file_penyelesaian_list', 'tanda_terima', 'tujuan_penerima_berkas', 'user'])->findOrFail($id);
        $logs = \App\Models\LogLayananULT::where('layananultid', $layananULT->id)
            ->orderByDesc('created_at')
            ->get();

        return view('layanan-ult.show', compact('layananULT', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'standar_pelayanan', 'tim_kerja', 'file_penyelesaian', 'file_penyelesaian_list', 'tanda_terima'])->findOrFail($id);

        $jenis_layanan = \App\Models\JenisLayanan::orderBy('nama_layanan')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $standar_pelayanan = \App\Models\StandarPelayanan::orderBy('nama')->get(['id', 'nama']);
        $perguruan_tinggi = $this->perguruanTinggiOptions();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();
        $petugas_penerima = \App\Models\TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();

        return view('layanan-ult.edit', compact('layananULT', 'status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_tamu', 'klasifikasi_layanan', 'standar_pelayanan', 'perguruan_tinggi', 'tim_kerja', 'petugas_penerima'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $layananULT = \App\Models\LayananULT::findOrFail($id);

        $this->normalizeBerkasInput($request);
        $this->normalizeKlasifikasiInput($request);

        $request->validate([
            'jenislayananid' => 'required',
            'kategoritamuid' => 'required',
            ...$this->klasifikasiDanAsalRules(),
            'tim_kerja' => 'required',
            'tim_kerja.*' => 'exists:tim_kerja,id',
            'tanggal' => 'required',
            'nama' => 'required|max:100',
            'deskripsi_layanan' => 'required',

            'statustindaklanjutid' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required_if:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'file_penyelesaian_list.*' => 'mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,mp3,mp4,zip|max:10240',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'lampiran' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'petugas_penerima' => 'nullable|exists:tujuan_penerima_berkas,id',
            'signature-tamu' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->input('dokumen') === 'YA' && $request->input('signature_otomatis_tamu') !== 'YA';
                }),
            ],
            'signature-petugas' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->input('dokumen') === 'YA' && $request->input('signature_otomatis_petugas') !== 'YA';
                }),
            ],
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            ...$this->klasifikasiDanAsalMessages(),
            'tim_kerja.required' => 'Tim kerja harus dipilih.',
            'tim_kerja.*.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama tamu harus diisi.',
            'nama.max' => 'Nama tamu tidak boleh lebih dari 100 karakter.',
            'deskripsi_layanan.required' => 'Deskripsi layanan harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian harus diisi saat status pengaduan selesai.',

            'file_penyelesaian_list.*.mimes' => 'File penyelesaian harus berformat: jpg, jpeg, png, pdf, doc, docx, xlsx, mp3, mp4, zip.',
            'file_penyelesaian_list.*.max' => 'Ukuran file penyelesaian maksimal 10MB.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'nama_berkas.max' => 'Nama berkas maksimal 100 karakter.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'lampiran.required_if' => 'Lampiran harus diisi.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'petugas_penerima.exists' => 'Petugas penerima tidak valid.',
            'signature-tamu.required' => 'Tanda tangan tamu wajib diisi ketika mengajukan berkas.',
            'signature-petugas.required' => 'Tanda tangan petugas wajib diisi ketika mengajukan berkas.',
        ]);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        $layananULT->update([
            'jenislayananid' => $request->jenislayananid,
            'kategoritamuid' => $request->kategoritamuid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            ...$this->asalTamuData($request),
            'deskripsi_layanan' => $request->deskripsi_layanan,

            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,

            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string) $statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,

            'dokumen' => $dokumenFlag,
            'petugas_penerima' => $request->filled('petugas_penerima') ? $request->petugas_penerima : null,
            'signature_otomatis_tamu' => $request->input('signature_otomatis_tamu') ?? 'TIDAK',
            'signature_tamu' => $dokumenFlag === 'YA' ? $request->input('signature-tamu') : null,
            'signature_otomatis_petugas' => $request->input('signature_otomatis_petugas') ?? 'TIDAK',
            'signature_petugas' => $dokumenFlag === 'YA' ? $request->input('signature-petugas') : null,
        ]);

        // Sync klasifikasi layanan & standar pelayanan (many-to-many)
        $layananULT->klasifikasi_layanan()->sync($request->klasifikasi_layanan);
        $layananULT->standar_pelayanan()->sync($request->standar_pelayanan);

        // Sync tim kerja (many-to-many)
        if ($request->has('tim_kerja') && is_array($request->tim_kerja)) {
            $layananULT->tim_kerja()->sync($request->tim_kerja);
        }

        // Handle deletion of existing penyelesaian files
        if ($request->has('delete_penyelesaian_ids') && is_array($request->delete_penyelesaian_ids)) {
            $layananULT->file_penyelesaian()->whereIn('id', $request->delete_penyelesaian_ids)->get()->each->delete();
        }

        // Handle file uploads for penyelesaian
        if ($request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if ($file->isValid()) {
                    $layananULT->file_penyelesaian()->create(\App\Models\LayananUltFilePenyelesaian::simpanFile($file, $file->getClientOriginalName()));
                }
            }
        }

        // Handle TandaTerima update/create
        if ($dokumenFlag === 'YA') {
            $tandaTerima = \App\Models\TandaTerima::where('layananultid', $layananULT->id)->first();

            if ($tandaTerima) {
                // Update existing TandaTerima
                $tandaTerima->update([
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'lampiran' => $request->lampiran,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            } else {
                // Create new TandaTerima
                \App\Models\TandaTerima::create([
                    'layananultid' => $layananULT->id,
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'lampiran' => $request->lampiran,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            }
        } else {
            // Delete TandaTerima if dokumen is set to TIDAK
            \App\Models\TandaTerima::where('layananultid', $layananULT->id)->delete();
        }

        // Create log entry
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'telah diperbarui oleh '.auth()->user()->name.'.',
        ]);

        // Trigger notification if status pengaduan is set
        $klasifikasiNames = $layananULT->klasifikasi_label;
        $title = null;
        $message = null;

        if ($layananULT->statuspengaduanid == '1') {
            $title = 'Pengaduan Telah Dibuka';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($layananULT->statuspengaduanid == '2') {
            $title = 'Pengaduan Telah Ditutup';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($title && $message) {
            $users = \App\Models\User::whereIn('roleid', [1, 7])->get();
            foreach ($users as $user) {
                \App\Events\NewNotification::dispatch(
                    $user->id,
                    '/ult/'.$layananULT->id.'/show',
                    $title,
                    $message
                );
            }
        }

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Memperbarui Layanan ULT',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Memperbarui Layanan ULT: ID '.$layananULT->id.', Nama: '.$layananULT->nama,
        ]);

        return redirect()->route('ult.index')->with('success', 'Layanan ULT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $layananULT = \App\Models\LayananULT::with([
            'file_penyelesaian_list',
            'kategori_tamu',
            'jenis_layanan',
            'klasifikasi_layanan',
            'tim_kerja',
        ])->findOrFail($id);

        \App\Models\HistoryHapusLayanan::create([
            'userid' => auth()->user()->id,
            'layanan' => 'Unit Layanan Terpadu',
            'kategori_tamu_pelapor' => $layananULT->kategori_tamu->nama_kategori,
            'jenis_layanan' => $layananULT->jenis_layanan->nama_layanan,
            'klasifikasi_layanan' => $layananULT->klasifikasi_label,
            'tim_kerja' => $layananULT->tim_kerja->pluck('nama_tim')->join(', '),
            'nama' => $layananULT->nama,
            'asal' => $layananULT->asal,
            'tanggal_layanan' => $layananULT->tanggal,
            'alasan_hapus' => $request->alasan_hapus,
            'tanggal_hapus' => now(),
        ]);

        // Delete all related files from storage
        $layananULT->file_penyelesaian_list->each->delete();

        $layananULT->delete();

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Menghapus Layanan ULT',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Menghapus Layanan ULT: ID '.$layananULT->id.', Nama: '.$layananULT->nama,
        ]);

        return back()->with('success', 'Layanan ULT berhasil dihapus.');
    }

    public function filePenyelesaian(string $id)
    {
        $file = \App\Models\LayananUltFilePenyelesaian::findOrFail($id);

        return $this->tampilkanBerkas($file->path_file, $file->nama_file);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,zip|max:51200', // allow zip up to 50MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx) atau ZIP (berisi Excel + folder dokumen-penyelesaian-pengaduan).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 50MB.',
        ]);

        $uploaded = $request->file('file');
        $extension = strtolower($uploaded->getClientOriginalExtension());

        try {
            $extraDirs = [];
            $import = null;

            if ($extension === 'zip') {
                // Check if ZipArchive is available
                if (! class_exists('ZipArchive')) {
                    throw new \Exception('Ekstensi PHP ZIP tidak tersedia. Silakan upload file Excel (.xlsx) saja tanpa ZIP, atau hubungi administrator untuk mengaktifkan ekstensi ZIP.');
                }

                $uuid = (string) Str::uuid();
                $baseRel = 'temp_zip_imports/'.$uuid; // relative to storage/app
                $basePath = storage_path('app/'.$baseRel);
                if (! is_dir($basePath)) {
                    mkdir($basePath, 0777, true);
                }

                // Simpan ZIP ke temp
                $zipStoredRel = $baseRel.'/source.zip';
                Storage::disk('local')->putFileAs($baseRel, $uploaded, 'source.zip');
                $zipPath = storage_path('app/'.$zipStoredRel);

                $zip = new \ZipArchive;
                if ($zip->open($zipPath) !== true) {
                    throw new \Exception('Gagal membuka file ZIP. Pastikan file ZIP tidak corrupt.');
                }
                if (! $zip->extractTo($basePath)) {
                    $zip->close();
                    throw new \Exception('Gagal mengekstrak file ZIP.');
                }
                $zip->close();

                // Cari file Excel (pertama yang ditemukan .xlsx/.xls/.csv)
                $excelFileRel = null; // relative to storage/app
                $excelExtensions = ['xlsx', 'xls', 'csv'];
                $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii as $file) {
                    if ($file->isDir()) {
                        continue;
                    }
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, $excelExtensions)) {
                        $excelFileRel = $baseRel.'/'.substr($file->getPathname(), strlen($basePath) + 1);
                        break;
                    }
                }
                if (! $excelFileRel) {
                    throw new \Exception('Tidak ditemukan file Excel di dalam ZIP.');
                }

                // Kumpulkan direktori file-penyelesaian-pengaduan (bisa lebih dari satu jika nested)
                $fileDirs = [];
                $rii2 = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii2 as $f) {
                    if ($f->isDir() && strtolower($f->getFilename()) === 'dokumen-penyelesaian-pengaduan') {
                        $fileDirs[] = $f->getPathname();
                    }
                }
                // Jika tidak ada folder khusus, tetap tambahkan root agar masih bisa cocok jika user taruh file di root
                if (empty($fileDirs)) {
                    $fileDirs[] = $basePath;
                }
                $extraDirs = $fileDirs;

                // Jalankan import menggunakan file Excel yang diekstrak
                $import = new \App\Imports\layananULTImport(auth()->id(), $extraDirs);
                \App\Services\XlsxNormalizer::normalize(storage_path('app/'.$excelFileRel));
                \Maatwebsite\Excel\Facades\Excel::import($import, $excelFileRel, 'local');
            } else {
                // Import biasa hanya data
                $import = new \App\Imports\layananULTImport(auth()->id());
                \App\Services\XlsxNormalizer::normalize($uploaded);
                \Maatwebsite\Excel\Facades\Excel::import($import, $uploaded);
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "File berhasil diimpor. Total: {$import->getImportedCount()} baris.",
                    'imported_count' => $import->getImportedCount(),
                ]);
            }

            return back()->with('success', "File berhasil diimpor. Total: {$import->getImportedCount()} baris.");
        } catch (\Throwable $e) {
            \Log::error('Import layanan ULT error: '.$e->getMessage());

            $errorMessage = $e->getMessage();
            $errors = [];

            if (strpos($errorMessage, 'Terjadi kesalahan import:') === 0) {
                $lines = explode("\n", $errorMessage);
                array_shift($lines);
                $errors = array_filter($lines);
            } else {
                $errors = [$errorMessage];
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal',
                    'errors' => $errors,
                ], 422);
            }

            return back()->with('errors', $errors)->with('error', 'Import gagal. Lihat detail error di bawah.');
        } finally {
            // Hasil ekstraksi ZIP selalu dibersihkan, termasuk saat gagal
            if (isset($basePath)) {
                $this->recursiveDelete($basePath);
            }
        }
    }

    /**
     * Export layanan ULT data with filters
     */
    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only([
                'jenislayananid', 'klasifikasilayananid',
                'search', 'query', 'range', 'ids',
                'tahun',
            ]);

            // Periode (filter Tahun) dikirim oleh komponen datatable sebagai filter_col_5
            // atau column_5. Normalisasi ke key "tahun".
            $tahun = $request->input('tahun')
                ?? $request->input('filter_col_5')
                ?? $request->input('column_5');
            if (is_numeric($tahun) && (int) $tahun > 0) {
                $filters['tahun'] = (int) $tahun;
            }

            $filename = 'ult_'.date('d-m-Y-His').'.xlsx';

            // Log Pengguna
            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Berhasil Meng Export Layanan ULT',
                'ip_address' => $request->realIp(),
                'lokasi' => $request->ipLocation(),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Berhasil Meng Export Layanan ULT.',
            ]);

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\layananULTExport($filters),
                $filename
            );

        } catch (\Exception $e) {
            \Log::error('Export error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Export gagal: '.$e->getMessage());
        }
    }

    /**
     * Recursively delete directory and all its contents
     */
    protected function recursiveDelete(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $file) {
            $file->isDir() ? rmdir($file->getRealPath()) : unlink($file->getRealPath());
        }
        rmdir($path);
    }
}
