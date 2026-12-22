<?php

namespace App\Http\Controllers;

use App\Models\LogPengaduan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel; // added for ZIP import
use ZipArchive; // added for temp dir naming
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource (juga handle export jika ?export=1)
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $userid = auth()->user()->id;
        $currentYear = now()->year;

        $oldestYear = (int) (Pengaduan::query()
            ->whereNotNull('tanggal_pengaduan')
            ->selectRaw('MIN(YEAR(tanggal_pengaduan)) as oldest_year')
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

        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();
        $platform_pengaduan = \App\Models\PlatformPengaduan::orderBy('nama_platform')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();

        if (in_array(auth()->user()->roles->id, [1, 5, 7])) {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_tamu',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja',
            ]);
        } else {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_tamu',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja',
            ])->where('userid', $userid);
        }

        // Untuk DataTable client-side, ambil semua data tanpa pagination
        $pengaduan = $query->orderByDesc('tanggal_pengaduan')->get();

        $setting = \App\Models\Settings::first();

        return view('pengaduan.index', compact('platform_pengaduan', 'status_pengaduan', 'klasifikasi_layanan', 'pengaduan', 'setting', 'tahun_options', 'currentYear'));
    }

    /**
     * Get data for DataTables (Yajra)
     */
    public function getData(Request $request)
    {
        $selectedYear = $request->input('filter_col_3') ?? $request->tahun;
        if (! is_numeric($selectedYear) || (int)$selectedYear <= 0) {
            $selectedYear = now()->year;
        }

        $query = \App\Models\Pengaduan::with([
            'platform_pengaduan:id,nama_platform',
            'klasifikasi_layanan',
            'status_pengaduan:id,nama_status_pengaduan',
        ])
        ->whereYear('tanggal_pengaduan', (int) $selectedYear)
        ->select('pengaduan.*');

        // Filter berdasarkan role
        if (in_array(auth()->user()->roles->id, [1, 5, 7])) {
            // Superadmin, Kabag, Admin - lihat semua
        } else {
            $query->where('userid', auth()->user()->id);
        }

        // Filter berdasarkan platform (dari dropdown)
        if ($request->filled('platformid')) {
            $query->where('platformid', $request->platformid);
        }

        // Filter berdasarkan status (dari dropdown)
        if ($request->filled('statuspengaduanid')) {
            $query->where('statuspengaduanid', $request->statuspengaduanid);
        }

        // Filter berdasarkan klasifikasi layanan (dari dropdown)
        if ($request->filled('klasifikasilayananid')) {
            $query->whereHas('klasifikasi_layanan', function ($q) use ($request) {
                $q->where('klasifikasi_layanan.id', $request->klasifikasilayananid);
            });
        }

        // Order by tanggal_pengaduan descending (newest first) by default
        $query->orderByDesc('tanggal_pengaduan');

        return \Yajra\DataTables\Facades\DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('tanggal_pengaduan', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal_pengaduan)->translatedFormat('d F Y').' WIB';
            })
            ->editColumn('platform_pengaduan', function ($row) {
                return $row->platform_pengaduan->nama_platform ?? '-';
            })
            ->editColumn('kategori_layanan_informasi', function ($row) {
                return $row->kategori_layanan_informasi ?? '-';
            })
            ->editColumn('klasifikasi_layanan', function ($row) {
                if ($row->klasifikasi_layanan && $row->klasifikasi_layanan->count() > 0) {
                    return $row->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
                }

                return '-';
            })
            ->addColumn('status', function ($row) {
                if ($row->statuspengaduanid == 1) {
                    return '<span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Buka</span>';
                } else {
                    return '<span class="badge bg-danger"><i class="ti ti-circle-dashed-x me-1"></i> Tutup</span>';
                }
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'pengaduan',
                    'modalDeleteTarget' => '#modalDataDeleteLayanan',
                    'accessName' => 'manage-pengaduan',
                    'useDataAttribute' => true,
                ])->render();
            })
            // Pencarian per-kolom (juga dipakai oleh global search agar akurat)
            ->filterColumn('identitas_pelapor', function ($q, $keyword) {
                $q->where('pengaduan.identitas_pelapor', 'like', "%{$keyword}%");
            })
            ->filterColumn('nama_instansi', function ($q, $keyword) {
                $q->where('pengaduan.nama_instansi', 'like', "%{$keyword}%");
            })
            ->filterColumn('kategori_layanan_informasi', function ($q, $keyword) {
                $q->where('pengaduan.kategori_layanan_informasi', 'like', "%{$keyword}%");
            })
            ->filterColumn('platform_pengaduan', function ($q, $keyword) {
                $q->whereHas('platform_pengaduan', function ($qq) use ($keyword) {
                    $qq->where('nama_platform', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('klasifikasi_layanan', function ($q, $keyword) {
                $q->whereHas('klasifikasi_layanan', function ($qq) use ($keyword) {
                    $qq->where('nama_klasifikasi', 'like', "%{$keyword}%");
                });
            })
            // Pencarian tanggal toleran: dukung nama bulan Indonesia/Inggris,
            // format dd/mm/yyyy, dd-mm-yyyy, yyyy-mm-dd, atau hanya angka bulan/tahun.
            ->filterColumn('tanggal_pengaduan', function ($q, $keyword) {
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
                // Normalisasi separator menjadi spasi
                $kwNorm = preg_replace('/[\/\-\.,]+/', ' ', $kwLower);
                $kwNorm = preg_replace('/\s+/', ' ', trim($kwNorm));
                $parts = $kwNorm === '' ? [] : explode(' ', $kwNorm);

                // Ganti nama bulan menjadi angka
                $normalized = array_map(function ($p) use ($bulanMap) {
                    return $bulanMap[$p] ?? $p;
                }, $parts);

                $q->where(function ($sub) use ($keyword, $normalized, $parts, $bulanMap) {
                    // 1) Cocokkan apa adanya terhadap kolom tanggal (string CAST)
                    $sub->whereRaw('CAST(pengaduan.tanggal_pengaduan AS CHAR) LIKE ?', ["%{$keyword}%"]);

                    // 2) Coba susun Y-m-d dari potongan angka (bulan sudah dinormalisasi)
                    $angka = array_values(array_filter($normalized, fn ($v) => ctype_digit($v)));

                    // 2a) Pola 3 bagian: dd mm yyyy / yyyy mm dd / mm dd yyyy
                    if (count($angka) >= 3) {
                        $a = $angka[0]; $b = $angka[1]; $c = $angka[2];
                        $candidates = [];
                        // yyyy-mm-dd
                        if (strlen($a) === 4) {
                            $candidates[] = sprintf('%04d-%02d-%02d', $a, $b, $c);
                        }
                        // dd-mm-yyyy
                        if (strlen($c) === 4) {
                            $candidates[] = sprintf('%04d-%02d-%02d', $c, $b, $a);
                            // mm-dd-yyyy (jaga-jaga)
                            $candidates[] = sprintf('%04d-%02d-%02d', $c, $a, $b);
                        }
                        foreach (array_unique($candidates) as $d) {
                            $sub->orWhere('pengaduan.tanggal_pengaduan', $d);
                        }
                    }

                    // 2b) Pola 2 bagian: bulan + tahun
                    if (count($angka) >= 2) {
                        [$x, $y] = [$angka[0], $angka[1]];
                        if (strlen($y) === 4 && (int) $x >= 1 && (int) $x <= 12) {
                            $sub->orWhereRaw('YEAR(pengaduan.tanggal_pengaduan) = ? AND MONTH(pengaduan.tanggal_pengaduan) = ?', [$y, (int) $x]);
                        }
                        if (strlen($x) === 4 && (int) $y >= 1 && (int) $y <= 12) {
                            $sub->orWhereRaw('YEAR(pengaduan.tanggal_pengaduan) = ? AND MONTH(pengaduan.tanggal_pengaduan) = ?', [$x, (int) $y]);
                        }
                    }

                    // 2c) Satu angka: tahun 4 digit / bulan / hari
                    if (count($angka) === 1) {
                        $n = $angka[0];
                        if (strlen($n) === 4) {
                            $sub->orWhereRaw('YEAR(pengaduan.tanggal_pengaduan) = ?', [$n]);
                        } elseif ((int) $n >= 1 && (int) $n <= 12) {
                            $sub->orWhereRaw('MONTH(pengaduan.tanggal_pengaduan) = ?', [(int) $n]);
                        } elseif ((int) $n >= 1 && (int) $n <= 31) {
                            $sub->orWhereRaw('DAY(pengaduan.tanggal_pengaduan) = ?', [(int) $n]);
                        }
                    }

                    // 3) Hanya nama bulan tanpa angka lain
                    foreach ($parts as $p) {
                        if (isset($bulanMap[$p])) {
                            $sub->orWhereRaw('MONTH(pengaduan.tanggal_pengaduan) = ?', [(int) $bulanMap[$p]]);
                        }
                    }
                });
            })
            ->rawColumns(['status', 'action'])
            ->smart(true)
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $platform_pengaduan = \App\Models\PlatformPengaduan::orderBy('nama_platform')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();

        return view('pengaduan.create', compact('platform_pengaduan', 'kategori_tamu', 'klasifikasi_layanan', 'status_tindaklanjut', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation disesuaikan untuk struktur baru
        $request->validate([
            'kategori_layanan_informasi' => 'required',
            'platformid' => 'required',
            'kategoritamuid' => 'required',
            'klasifikasi_layanan' => 'required',
            'klasifikasi_layanan.*' => 'exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required',
            'timkerjaid.*' => 'exists:tim_kerja,id',

            'identitas_pelapor_instagram' => 'required_if:platformid,1|max:100',
            'identitas_pelapor_whatsapp' => 'required_if:platformid,2|max:100',
            'identitas_pelapor_email' => 'required_if:platformid,3|max:100',
            'identitas_pelapor_lapor' => 'required_if:platformid,4|max:100',
            'identitas_pelapor_empat' => 'required_if:platformid,5|max:100',
            'nomor_agenda' => 'required_if:platformid,5|max:100',
            'identitas_pelapor_lainnya' => 'required_unless:platformid,1,2,3,4,5|max:100',

            // 'nama_instansi' => 'required|max:100',

            'statustindaklanjutid' => 'required',
            'tanggal_tindaklanjut' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required',
            'deskripsi_pengaduan' => 'required',
            'tanggal_pengaduan' => 'required',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',

            'file_penyelesaian_list.0' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip',
            'file_penyelesaian_list.*' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip',
        ], [
            'kategori_layanan_informasi.required' => 'Kategori layanan informasi harus diisi.',
            'platformid.required' => 'Platform harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            'klasifikasi_layanan.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasi_layanan.min' => 'Minimal pilih satu klasifikasi layanan.',
            'klasifikasi_layanan.*.exists' => 'Klasifikasi layanan tidak valid.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'timkerjaid.min' => 'Minimal pilih satu tim kerja.',
            'timkerjaid.*.exists' => 'Tim kerja tidak valid.',

            'identitas_pelapor_instagram.required_if' => 'Identitas pelapor Instagram harus diisi.',
            'identitas_pelapor_whatsapp.required_if' => 'Identitas pelapor WhatsApp harus diisi.',
            'identitas_pelapor_email.required_if' => 'Identitas pelapor Email harus diisi.',
            'identitas_pelapor_lapor.required_if' => 'Identitas pelapor Lapor harus diisi.',
            'identitas_pelapor_empat.required_if' => 'Identitas pelapor Empat harus diisi.',
            'identitas_pelapor_lainnya.required_unless' => 'Identitas pelapor harus diisi.',
            'nomor_agenda.required_if' => 'Nomor agenda harus diisi untuk platform ini.',

            // 'nama_instansi.required' => 'Nama instansi harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindak lanjut harus diisi.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'deskripsi_pengaduan.required' => 'Deskripsi pengaduan harus diisi.',
            'tanggal_pengaduan.required' => 'Tanggal pengaduan harus diisi.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian pengaduan harus diisi.',

            'file_penyelesaian_list.0.max' => 'Ukuran file maksimal 10MB.',
            'file_penyelesaian_list.0.mimes' => 'Format file tidak didukung, hanya jpg, jpeg, png, pdf, doc, docx, mp3, mp4, xlsx, zip.',
            'file_penyelesaian_list.*.max' => 'Ukuran file maksimal 10MB.',
            'file_penyelesaian_list.*.mimes' => 'Format file tidak didukung, hanya jpg, jpeg, png, pdf, doc, docx, mp3, mp4, xlsx, zip.',
        ]);
        

        $identitasMap = [
            '1' => $request->identitas_pelapor_instagram,
            '2' => $request->identitas_pelapor_whatsapp,
            '3' => $request->identitas_pelapor_email,
            '4' => $request->identitas_pelapor_lapor,
            '5' => $request->identitas_pelapor_empat,
        ];
        $identitas = $identitasMap[$request->platformid] ?? $request->identitas_pelapor_lainnya;

        // Create pengaduan record
        $pengaduan = Pengaduan::create([
            'kategori_layanan_informasi' => $request->kategori_layanan_informasi,
            'userid' => auth()->id(),
            'platformid' => $request->platformid,
            'kategoritamuid' => $request->kategoritamuid,
            'identitas_pelapor' => $identitas,
            'nomor_agenda' => $request->platformid == 5 ? $request->nomor_agenda : null,
            'nama_instansi' => $request->nama_instansi ?? '-',
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut,
            'statuspengaduanid' => $request->statuspengaduanid,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'tanggal_pengaduan' => $request->tanggal_pengaduan,
            'tanggal_penyelesaian_pengaduan' => $request->statuspengaduanid == 2 ? $request->tanggal_penyelesaian_pengaduan : null,
            // 'bukti_dokumen_tindaklanjut' => 'TIDAK', // Feature removed
        ]);

        // Attach klasifikasi layanan (many-to-many)
        if ($request->has('klasifikasi_layanan')) {
            $pengaduan->klasifikasi_layanan()->attach($request->klasifikasi_layanan);
        }

        // Attach tim kerja (many-to-many)
        if ($request->has('timkerjaid')) {
            $pengaduan->tim_kerja()->attach($request->timkerjaid);
        }

        // Handle file penyelesaian
        if ($request->has('sertakan_file_penyelesaian') && $request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if (! $file) {
                    continue;
                }

                $originalName = $file->getClientOriginalName();
                // Simpan dengan nama asli file
                $storedPath = $file->storeAs('dokumen-penyelesaian-pengaduan', $originalName, 'public');

                \App\Models\PengaduanFilePenyelesaian::create([
                    'pengaduanid' => $pengaduan->id,
                    'nama_file' => $originalName,
                    'path_file' => $storedPath,
                    'ukuran_file' => $file->getSize(),
                    'tipe_file' => $file->getClientMimeType(),
                ]);
            }
        }

        // Send notification if pengaduan is closed
        $klasifikasiNames = $pengaduan->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
        $title = null;
        $message = null;

        if ($pengaduan->statuspengaduanid == 1) {
            $title = 'Layanan Informasi Telah Dibuka';
            $message = 'Layanan Informasi terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($pengaduan->statuspengaduanid == 2) {
            $title = 'Layanan Informasi Telah Ditutup';
            $message = 'Layanan Informasi terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($title && $message) {
            $users = \App\Models\User::whereIn('roleid', [1, 7])->get();
            foreach ($users as $user) {
                \App\Events\NewNotification::dispatch(
                    $user->id,
                    '/pengaduan/'.$pengaduan->id.'/show',
                    $title,
                    $message
                );
            }
        }

        // Log the activity
        LogPengaduan::create([
            'pengaduanid' => $pengaduan->id,
            'activity' => 'created',
            'description' => 'Layanan Informasi dibuat oleh '.auth()->user()->name.'.',
        ]);

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Menambahkan Layanan Informasi',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Menambahkan Layanan Informasi: ID '.$pengaduan->id.', Nama: '.$pengaduan->nama,
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Layanan Informasi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::with([
            'user',
            'kategori_tamu',
            'klasifikasi_layanan',
            'status_tindak_lanjut',
            'status_pengaduan',
            'tim_kerja',
            'file_penyelesaian',
        ])->findOrFail($id);
        $logs = \App\Models\LogPengaduan::where('pengaduanid', $id)->orderByDesc('created_at')->get();

        return view('pengaduan.show', compact('pengaduan', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::findOrFail($id);
        $platform_pengaduan = \App\Models\PlatformPengaduan::orderBy('nama_platform')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();

        return view('pengaduan.edit', compact('pengaduan', 'platform_pengaduan', 'kategori_tamu', 'klasifikasi_layanan', 'status_tindaklanjut', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Validasi disesuaikan dengan create: tanggal_tindaklanjut required, deskripsi_tindaklanjut required
        $request->validate([
            'kategori_layanan_informasi' => 'required',
            'platformid' => 'required',
            'kategoritamuid' => 'required',
            'klasifikasi_layanan' => 'required',
            'klasifikasi_layanan.*' => 'exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required',
            'timkerjaid.*' => 'exists:tim_kerja,id',

            'identitas_pelapor_instagram' => 'required_if:platformid,1|max:100',
            'identitas_pelapor_whatsapp' => 'required_if:platformid,2|max:100',
            'identitas_pelapor_email' => 'required_if:platformid,3|max:100',
            'identitas_pelapor_lapor' => 'required_if:platformid,4|max:100',
            'identitas_pelapor_empat' => 'required_if:platformid,5|max:100',
            'nomor_agenda' => 'required_if:platformid,5|max:100',
            'identitas_pelapor_lainnya' => 'required_unless:platformid,1,2,3,4,5|max:100',

            // 'nama_instansi' => 'required|max:100',

            'statustindaklanjutid' => 'required',
            'tanggal_tindaklanjut' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required',
            'deskripsi_pengaduan' => 'required',
            'tanggal_pengaduan' => 'required',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',

            'file_penyelesaian_list.0' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip',
            'file_penyelesaian_list.*' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip',
        ], [
            'kategori_layanan_informasi.required' => 'Kategori layanan informasi harus diisi.',
            'platformid.required' => 'Platform harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            'klasifikasi_layanan.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasi_layanan.min' => 'Minimal pilih satu klasifikasi layanan.',
            'klasifikasi_layanan.*.exists' => 'Klasifikasi layanan tidak valid.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'timkerjaid.min' => 'Minimal pilih satu tim kerja.',
            'timkerjaid.*.exists' => 'Tim kerja tidak valid.',

            'identitas_pelapor_instagram.required_if' => 'Identitas pelapor Instagram harus diisi.',
            'identitas_pelapor_whatsapp.required_if' => 'Identitas pelapor WhatsApp harus diisi.',
            'identitas_pelapor_email.required_if' => 'Identitas pelapor Email harus diisi.',
            'identitas_pelapor_lapor.required_if' => 'Identitas pelapor Lapor harus diisi.',
            'identitas_pelapor_empat.required_if' => 'Identitas pelapor Empat harus diisi.',
            'identitas_pelapor_lainnya.required_unless' => 'Identitas pelapor harus diisi.',
            'nomor_agenda.required_if' => 'Nomor agenda harus diisi untuk platform ini.',

            // 'nama_instansi.required' => 'Nama instansi harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindak lanjut harus diisi.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'deskripsi_pengaduan.required' => 'Deskripsi pengaduan harus diisi.',
            'tanggal_pengaduan.required' => 'Tanggal pengaduan harus diisi.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian pengaduan harus diisi.',

            'file_penyelesaian_list.0.max' => 'Ukuran file maksimal 10MB.',
            'file_penyelesaian_list.0.mimes' => 'Format file tidak didukung, hanya jpg, jpeg, png, pdf, doc, docx, mp3, mp4, xlsx, zip.',
            'file_penyelesaian_list.*.max' => 'Ukuran file maksimal 10MB.',
            'file_penyelesaian_list.*.mimes' => 'Format file tidak didukung, hanya jpg, jpeg, png, pdf, doc, docx, mp3, mp4, xlsx, zip.',
        ]);

        $identitasMap = [
            '1' => $request->identitas_pelapor_instagram,
            '2' => $request->identitas_pelapor_whatsapp,
            '3' => $request->identitas_pelapor_email,
            '4' => $request->identitas_pelapor_lapor,
            '5' => $request->identitas_pelapor_empat,
        ];
        $identitas = $identitasMap[$request->platformid] ?? $request->identitas_pelapor_lainnya;

        $pengaduan->update([
            'kategori_layanan_informasi' => $request->kategori_layanan_informasi,
            'platformid' => $request->platformid,
            'kategoritamuid' => $request->kategoritamuid,
            'identitas_pelapor' => $identitas,
            'nomor_agenda' => $request->platformid == 5 ? $request->nomor_agenda : null,
            'nama_instansi' => $request->nama_instansi ?? '-',
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut,
            'statuspengaduanid' => $request->statuspengaduanid,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'tanggal_pengaduan' => $request->tanggal_pengaduan,
            'tanggal_penyelesaian_pengaduan' => $request->statuspengaduanid == 2 ? $request->tanggal_penyelesaian_pengaduan : null,
            // 'bukti_dokumen_tindaklanjut' => 'TIDAK', // Feature removed
        ]);

        // Update klasifikasi layanan (many-to-many)
        if ($request->has('klasifikasi_layanan')) {
            $pengaduan->klasifikasi_layanan()->sync($request->klasifikasi_layanan);
        }

        // Update tim kerja (many-to-many)
        if ($request->has('timkerjaid')) {
            $pengaduan->tim_kerja()->sync($request->timkerjaid);
        }

        // Handle file penyelesaian deletion
        $deletePenyelesaianIds = array_filter((array) $request->input('delete_file_penyelesaian_ids', []), fn ($v) => is_numeric($v));
        if ($deletePenyelesaianIds) {
            $filesToDelete = \App\Models\PengaduanFilePenyelesaian::where('pengaduanid', $pengaduan->id)
                ->whereIn('id', $deletePenyelesaianIds)
                ->get();
            foreach ($filesToDelete as $f) {
                Storage::delete($f->path_file);
                $f->delete();
            }
        }

        // Upload file penyelesaian baru jika ada
        if ($request->has('sertakan_file_penyelesaian') && $request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if (! $file) {
                    continue;
                }

                $originalName = $file->getClientOriginalName();
                // Simpan dengan nama asli file
                $storedPath = $file->storeAs('dokumen-penyelesaian-pengaduan', $originalName, 'public');

                \App\Models\PengaduanFilePenyelesaian::create([
                    'pengaduanid' => $pengaduan->id,
                    'nama_file' => $originalName,
                    'path_file' => $storedPath,
                    'ukuran_file' => $file->getSize(),
                    'tipe_file' => $file->getClientMimeType(),
                ]);
            }
        }
        
        // Send notification if statuspengaduanid changed
        $oldStatusPengaduanId = $pengaduan->statuspengaduanid;
        $klasifikasiNames = $pengaduan->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
        $title = null;
        $message = null;

        if ($pengaduan->statuspengaduanid == 1) {
            $title = 'Layanan Informasi Telah Dibuka';
            $message = 'Layanan Informasi terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($pengaduan->statuspengaduanid == 2) {
            $title = 'Layanan Informasi Telah Ditutup';
            $message = 'Layanan Informasi terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($oldStatusPengaduanId != $request->statuspengaduanid) {
            if ($title && $message) {
                $users = \App\Models\User::whereIn('roleid', [1, 7])->get();

                foreach ($users as $user) {
                    \App\Events\NewNotification::dispatch(
                        $user->id,
                        '/pengaduan/'.$pengaduan->id.'/show',
                        $title,
                        $message
                    );
                }
            }
        }

        // Log Pengaduan
        LogPengaduan::create([
            'pengaduanid' => $pengaduan->id,
            'activity' => 'updated',
            'description' => 'Layanan Informasi diubah oleh '.auth()->user()->name.'.',
        ]);

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Memperbarui Layanan Informasi',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Memperbarui Layanan Informasi: ID '.$pengaduan->id.', Nama: '.$pengaduan->nama,
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Layanan Informasi berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $pengaduan = \App\Models\Pengaduan::with([
            'file_penyelesaian',
            'kategori_tamu',
            'klasifikasi_layanan',
            'tim_kerja',
        ])->findOrFail($id);

        // Hapus file penyelesaian
        foreach ($pengaduan->file_penyelesaian as $file) {
            if (Storage::disk('public')->exists($file->path_file)) {
                Storage::disk('public')->delete($file->path_file);
            }
            $file->delete();
        }

        // Hapus log terkait
        \App\Models\HistoryHapusLayanan::create([
            'userid' => auth()->user()->id,
            'layanan' => 'Layanan Informasi',
            'kategori_tamu_pelapor' => $pengaduan->kategori_tamu->nama_kategori,
            'jenis_layanan' => $pengaduan->jenis_layanan->nama_layanan ?? null,
            'klasifikasi_layanan' => $pengaduan->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', '),
            'tim_kerja' => $pengaduan->tim_kerja->pluck('nama_tim')->join(', '),
            'nama' => $pengaduan->identitas_pelapor,
            'asal' => $pengaduan->nama_instansi,
            'nomor_agenda' => $pengaduan->nomor_agenda ?? null,
            'tanggal_layanan' => $pengaduan->tanggal_pengaduan,
            'alasan_hapus' => $request->alasan_hapus,
            'tanggal_hapus' => now(),
        ]);

        // Detach many-to-many relationships
        $pengaduan->klasifikasi_layanan()->detach();
        $pengaduan->tim_kerja()->detach();

        $pengaduan->delete();

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil Menghapus Layanan Informasi',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil Menghapus Layanan Informasi: ID '.$pengaduan->id.', Nama: '.$pengaduan->nama,
        ]);

        return back()->with('success', 'Layanan Informasi dan file terkait berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,zip|max:51200', // allow zip up to 50MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx) atau ZIP (berisi Excel + folder dokumen-bukti-tindaklanjut).',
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
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Gagal membuka file ZIP. Pastikan file ZIP tidak corrupt.');
                }
                if (! $zip->extractTo($basePath)) {
                    $zip->close();
                    $this->recursiveDelete($basePath);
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
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Tidak ditemukan file Excel di dalam ZIP.');
                }

                // Kumpulkan direktori dokumen-bukti-tindaklanjut dan dokumen-penyelesaian-pengaduan
                $buktiDirs = [];
                $rii2 = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii2 as $f) {
                    if ($f->isDir()) {
                        $folderName = strtolower($f->getFilename());
                        if (in_array($folderName, ['dokumen-penyelesaian-pengaduan'])) {
                            $buktiDirs[] = $f->getPathname();
                        }
                    }
                }
                // Jika tidak ada folder khusus, tetap tambahkan root agar masih bisa cocok jika user taruh file di root
                if (empty($buktiDirs)) {
                    $buktiDirs[] = $basePath;
                }
                $extraDirs = $buktiDirs;

                // Jalankan import menggunakan file Excel yang diekstrak
                $import = new \App\Imports\PengaduanImport(auth()->id(), $extraDirs);
                \App\Services\XlsxNormalizer::normalize(storage_path('app/'.$excelFileRel));
                Excel::import($import, $excelFileRel, 'local');

                // Cleanup ekstraksi setelah selesai
                $this->recursiveDelete($basePath);
            } else {
                // Import biasa hanya data
                $import = new \App\Imports\PengaduanImport(auth()->id());
                \App\Services\XlsxNormalizer::normalize($uploaded);
                Excel::import($import, $uploaded);
            }

            // Ambil ulang data terbaru (mirip index) untuk sinkron tanpa reload
            $userid = auth()->id();
            $limit = (int) $request->get('limit', 5);
            $search = $request->get('query');
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_tamu',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja',
            ]);

            if (auth()->user()->roles->id !== 1 && auth()->user()->roles->id !== 5) {
                $query->where('userid', $userid);
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('identitas_pelapor', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            }
            if ($request->filled('platformid')) {
                $query->where('platformid', $request->platformid);
            }
            if ($request->filled('statuspengaduanid')) {
                $query->where('statuspengaduanid', $request->statuspengaduanid);
            }

            $pengaduan = $query->orderByDesc('created_at')->paginate($limit);

            if ($request->ajax() || $request->wantsJson()) {
                // Tambah variabel yang dibutuhkan oleh view index
                $platform_pengaduan = \App\Models\PlatformPengaduan::all();
                $status_pengaduan = \App\Models\StatusPengaduan::all();
                $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
                $setting = \App\Models\Settings::first();

                $currentYear = now()->year;
                $oldestYear = (int) (\App\Models\Pengaduan::query()
                    ->whereNotNull('tanggal_pengaduan')
                    ->selectRaw('MIN(YEAR(tanggal_pengaduan)) as oldest_year')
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

                $html = view('pengaduan.index', compact(
                    'pengaduan',
                    'platform_pengaduan',
                    'status_pengaduan',
                    'klasifikasi_layanan',
                    'setting',
                    'tahun_options',
                    'currentYear'
                ))->render();

                return response()->json([
                    'success' => true,
                    'message' => "File berhasil diimpor. Total: {$import->getImportedCount()} baris.",
                    'imported_count' => $import->getImportedCount(),
                    'html' => $html,
                    'pagination' => [
                        'current_page' => $pengaduan->currentPage(),
                        'last_page' => $pengaduan->lastPage(),
                        'total' => $pengaduan->total(),
                    ],
                ]);
            }

            return back()->with('success', "File berhasil diimpor. Total: {$import->getImportedCount()} baris.");
        } catch (\Throwable $e) {
            \Log::error('Import layanan informasi error: '.$e->getMessage());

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
        }
    }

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
            $file->isDir() ? rmdir($file->getPathname()) : @unlink($file->getPathname());
        }
        @rmdir($path);
    }

    /**
     * Export pengaduan data with filters
     */
    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['platformid', 'statuspengaduanid', 'statustindaklanjutid', 'klasifikasilayananid', 'query', 'ids', 'filter_col_3', 'filter_col_4', 'filter_col_5', 'filter_col_6']);

            $filename = 'layanan_informasi_'.date('d-m-Y-His').'.xlsx';

            // Log Pengguna
            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Berhasil Meng Export Layanan Informasi',
                'ip_address' => $request->realIp(),
                'lokasi' => $request->ipLocation(),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Berhasil Meng Export Layanan Informasi.',
            ]);

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PengaduanExport(auth()->user(), $filters),
                $filename
            );

        } catch (\Exception $e) {
            \Log::error('Export layanan informasi error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Export gagal: '.$e->getMessage());
        }
    }
}
