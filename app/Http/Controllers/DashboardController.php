<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();

        // Helper function: Cek apakah user punya data, jika tidak ada tampilkan semua data
        $shouldFilterByUser = function ($model, $userColumn = 'userid') use ($currentUser) {
            $hasUserData = $model::where($userColumn, $currentUser->id)->exists();

            return $hasUserData;
        };

        // Data pengaduan bulanan (line chart)
        $hasUserPengaduan = $shouldFilterByUser(\App\Models\Pengaduan::class);
        $pengaduanQuery = \App\Models\Pengaduan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', date('Y'));

        if ($hasUserPengaduan) {
            $pengaduanQuery->where('userid', $currentUser->id);
        }

        $pengaduan_bulanan = $pengaduanQuery->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $layanan_bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $layanan_bulanan[] = $pengaduan_bulanan[$i] ?? 0;
        }

        // Data pengaduan per platform per bulan (line chart)
        $platformList = \App\Models\PlatformPengaduan::all();
        $layanan_per_jenis_bulanan = [];
        foreach ($platformList as $platform) {
            $platformQuery = \App\Models\Pengaduan::where('platformid', $platform->id)
                ->whereYear('created_at', date('Y'));

            if ($hasUserPengaduan) {
                $platformQuery->where('userid', $currentUser->id);
            }

            $data = $platformQuery->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray();
            $layanan_per_jenis_bulanan[] = [
                'jenis' => $platform->nama_platform,
                'data' => array_map(fn ($i) => $data[$i] ?? 0, range(1, 12)),
            ];
        }

        // Top 5 kategori tamu (bar chart)
        $kategoriQuery = \App\Models\KategoriTamu::withCount(['pengaduan' => function ($query) use ($hasUserPengaduan, $currentUser) {
            if ($hasUserPengaduan) {
                $query->where('userid', $currentUser->id);
            }
        }]);

        $kategori_tamu = $kategoriQuery->orderByDesc('pengaduan_count')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'nama_kategori' => $item->nama_kategori,
                'jumlah' => $item->pengaduan_count,
            ])
            ->toArray();

        // Klasifikasi Layanan Pengaduan (horizontal bar chart) - menggunakan many-to-many relationship
        $klasifikasiLayananPengaduanData = [];

        // Get all klasifikasi layanan
        $klasifikasiLayananList = \App\Models\KlasifikasiLayanan::all();

        foreach ($klasifikasiLayananList as $klasifikasi) {
            // Count pengaduan through pivot table
            $query = \App\Models\PengaduanKlasifikasiLayanan::where('klasifikasilayananid', $klasifikasi->id);

            if ($hasUserPengaduan) {
                // Join with pengaduan table to filter by userid
                $query->whereHas('pengaduan', function ($q) use ($currentUser) {
                    $q->where('userid', $currentUser->id);
                });
            }

            $count = $query->count();

            if ($count > 0) {
                $klasifikasiLayananPengaduanData[] = [
                    'nama_klasifikasi' => $klasifikasi->nama_klasifikasi,
                    'jumlah' => $count,
                ];
            }
        }

        // Sort by jumlah descending
        usort($klasifikasiLayananPengaduanData, function ($a, $b) {
            return $b['jumlah'] - $a['jumlah'];
        });

        // Pie chart status pengaduan (status_pengaduan)
        $status_layanan_data = \App\Models\StatusPengaduan::withCount(['pengaduan' => function ($query) use ($hasUserPengaduan, $currentUser) {
            if ($hasUserPengaduan) {
                $query->where('userid', $currentUser->id);
            }
        }])
            ->get()
            ->map(fn ($item) => [
                'status' => $item->nama_status_pengaduan,
                'jumlah' => $item->pengaduan_count,
            ])
            ->toArray();

        // Pie chart status tindaklanjut
        $status_tindaklanjut_chart = \App\Models\StatusTindakLanjut::withCount(['pengaduan' => function ($query) use ($hasUserPengaduan, $currentUser) {
            if ($hasUserPengaduan) {
                $query->where('userid', $currentUser->id);
            }
        }])
            ->get()
            ->map(fn ($item) => [
                'status' => $item->nama_status_tindaklanjut ?? $item->nama_status ?? $item->status ?? '-',
                'jumlah' => $item->pengaduan_count,
            ])
            ->toArray();

        // Data layanan ULT per bulan (line chart)
        $hasUserLayananULT = $shouldFilterByUser(\App\Models\LayananULT::class);
        $layananULTQuery = \App\Models\LayananULT::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal', date('Y'));

        if ($hasUserLayananULT) {
            $layananULTQuery->where('userid', $currentUser->id);
        }

        $dataPerBulan = $layananULTQuery->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $dataPerBulanArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataPerBulanArr[] = $dataPerBulan[$i] ?? 0;
        }

        // Klasifikasi Layanan ULT (horizontal bar chart) - semua klasifikasi
        $klasifikasiLayananULTData = [];
        $klasifikasiLayanan = \App\Models\KlasifikasiLayanan::with(['layanan_ult' => function ($query) use ($hasUserLayananULT, $currentUser) {
            if ($hasUserLayananULT) {
                $query->where('userid', $currentUser->id);
            }
        }])->get();

        foreach ($klasifikasiLayanan as $klasifikasi) {
            $count = $klasifikasi->layanan_ult->count();
            if ($count > 0) {
                $klasifikasiLayananULTData[] = [
                    'nama_klasifikasi' => $klasifikasi->nama_klasifikasi,
                    'jumlah' => $count,
                ];
            }
        }

        // Sort by jumlah descending
        usort($klasifikasiLayananULTData, function ($a, $b) {
            return $b['jumlah'] - $a['jumlah'];
        });

        // Top 5 jenis layanan (bar chart) - menggunakan relasi many-to-many
        $topKlasifikasiData = [];
        foreach ($klasifikasiLayanan as $klasifikasi) {
            $count = $klasifikasi->layanan_ult->count();
            if ($count > 0) {
                $topKlasifikasiData[] = (object) [
                    'klasifikasi_layanan' => (object) [
                        'nama_klasifikasi' => $klasifikasi->nama_klasifikasi,
                    ],
                    'total' => $count,
                ];
            }
        }

        // Sort by total dan ambil top 5
        usort($topKlasifikasiData, function ($a, $b) {
            return $b->total - $a->total;
        });
        $topKlasifikasi = array_slice($topKlasifikasiData, 0, 5);

        // Bar chart layanan per tim kerja - menggunakan relasi many-to-many
        $timkerjaData = [];
        $timKerja = \App\Models\TimKerja::with(['layanan_ult' => function ($query) use ($hasUserLayananULT, $currentUser) {
            if ($hasUserLayananULT) {
                $query->where('userid', $currentUser->id);
            }
        }])->get();

        foreach ($timKerja as $tim) {
            $count = $tim->layanan_ult->count();
            if ($count > 0) {
                $timkerjaData[] = [
                    'nama_tim' => $tim->nama_tim,
                    'jumlah' => $count,
                ];
            }
        }

        $timkerja_chart = $timkerjaData;

        // Data pengajuan audiensi (untuk chart pengajuan)
        $hasUserPengajuan = $shouldFilterByUser(\App\Models\PengajuanAudiensi::class);
        $pengajuanQuery = \App\Models\PengajuanAudiensi::select('status', 'created_at')
            ->where('status', '!=', 'draft')
            ->whereYear('created_at', date('Y'));

        if ($hasUserPengajuan) {
            $pengajuanQuery->where('userid', $currentUser->id);
        }

        $pengajuan = $pengajuanQuery->get();

        // Data rekapitulasi audiensi (untuk chart)
        $hasUserRekapAudiensi = $shouldFilterByUser(\App\Models\RekapitulasiAudiensi::class);
        $rekapAudiensiQuery = \App\Models\RekapitulasiAudiensi::whereYear('created_at', date('Y'));

        if ($hasUserRekapAudiensi) {
            $rekapAudiensiQuery->where('userid', $currentUser->id);
        }

        $rekapAudiensi = $rekapAudiensiQuery->get();

        // Data buku register pelayanan informasi publik (untuk chart)
        $hasUserBukuRegister = $shouldFilterByUser(\App\Models\BukuRegisterPelayananInformasiPublik::class);
        $bukuRegisterQuery = \App\Models\BukuRegisterPelayananInformasiPublik::whereYear('created_at', date('Y'));

        if ($hasUserBukuRegister) {
            $bukuRegisterQuery->where('userid', $currentUser->id);
        }

        $bukuRegister = $bukuRegisterQuery->get();

        // Top 10 kategori informasi terbanyak (horizontal bar chart)
        $topKategoriInformasiQuery = \App\Models\KategoriInformasi::withCount(['buku_register' => function ($query) use ($hasUserBukuRegister, $currentUser) {
            if ($hasUserBukuRegister) {
                $query->where('userid', $currentUser->id);
            }
        }]);

        $topKategoriInformasi = $topKategoriInformasiQuery->having('buku_register_count', '>', 0)
            ->orderByDesc('buku_register_count')
            ->limit(10)
            ->get()
            ->map(fn ($item) => [
                'nama_kategori' => $item->nama_kategori_informasi,
                'jumlah' => $item->buku_register_count,
            ])
            ->toArray();

        // Pie chart status permohonan buku register
        $statusPermohonanBukuRegisterQuery = \App\Models\BukuRegisterPelayananInformasiPublik::selectRaw('status_permohonan, COUNT(*) as jumlah')
            ->whereNotNull('status_permohonan');

        if ($hasUserBukuRegister) {
            $statusPermohonanBukuRegisterQuery->where('userid', $currentUser->id);
        }

        $statusPermohonanBukuRegister = $statusPermohonanBukuRegisterQuery->groupBy('status_permohonan')
            ->get()
            ->map(fn ($item) => [
                'status' => $item->status_permohonan,
                'jumlah' => $item->jumlah,
            ])
            ->toArray();

        // Data penerimaan berkas ULT per bulan (line chart)
        $hasUserPenerimaanBerkasULT = \App\Models\LayananULT::whereNotNull('status_penerimaan_berkas')
            ->where('status_penerimaan_berkas', 'Sudah Diterima')
            ->where('userid', $currentUser->id)
            ->exists();

        $penerimaanBerkasULTQuery = \App\Models\LayananULT::whereNotNull('status_penerimaan_berkas')
            ->where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', date('Y'));

        if ($hasUserPenerimaanBerkasULT) {
            $penerimaanBerkasULTQuery->where('userid', $currentUser->id);
        }

        $penerimaanBerkasULT = $penerimaanBerkasULTQuery->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();

        $penerimaanBerkasULTArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $penerimaanBerkasULTArr[] = $penerimaanBerkasULT[$i] ?? 0;
        }

        // Data penerimaan berkas Non-ULT per bulan (line chart)
        $hasUserPenerimaanBerkasNonULT = \App\Models\PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
            ->where('userid', $currentUser->id)
            ->exists();

        $penerimaanBerkasNonULTQuery = \App\Models\PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', date('Y'));

        if ($hasUserPenerimaanBerkasNonULT) {
            $penerimaanBerkasNonULTQuery->where('userid', $currentUser->id);
        }

        $penerimaanBerkasNonULT = $penerimaanBerkasNonULTQuery->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();

        $penerimaanBerkasNonULTArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $penerimaanBerkasNonULTArr[] = $penerimaanBerkasNonULT[$i] ?? 0;
        }

        // Jadwal Kegiatan
        $jadwalKegiatanQuery = \App\Models\JadwalKegiatan::whereYear('created_at', date('Y'));
        $jadwalKegiatan = $jadwalKegiatanQuery->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();

        $jadwalKegiatanArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $jadwalKegiatanArr[] = $jadwalKegiatan[$i] ?? 0;
        }

        // Jadwal Kegiatan Barchart by pj kegiatan
        $jadwalKegiatanPj = [];
        $pjkegiatanlist = \App\Models\PJKegiatan::all();

        foreach ($pjkegiatanlist as $pj) {
            $count = \App\Models\JadwalKegiatan::where('pjkegiatanid', $pj->id)
                ->whereYear('created_at', date('Y'))
                ->count();

            if ($count > 0) {
                $jadwalKegiatanPj[$pj->nama_pj] = $count;
            }
        }

        return view('dashboard.index', [
            'pengaduan_bulanan' => $layanan_bulanan,
            'pengaduan_per_jenis_bulanan' => $layanan_per_jenis_bulanan,
            'kategori_tamu' => $kategori_tamu,
            'klasifikasi_layanan_pengaduan' => $klasifikasiLayananPengaduanData,
            'status_tindaklanjut_data' => $status_layanan_data,
            'status_tindaklanjut_chart' => $status_tindaklanjut_chart,
            'dataPerBulan' => $dataPerBulanArr,
            'klasifikasi_layanan_ult' => $klasifikasiLayananULTData,
            'topKlasifikasi' => $topKlasifikasi,
            'timkerja_chart' => $timkerja_chart,
            'pengajuan' => $pengajuan,
            'rekapAudiensi' => $rekapAudiensi,
            'bukuRegister' => $bukuRegister,
            'statusPermohonanBukuRegister' => $statusPermohonanBukuRegister,
            'topKategoriInformasi' => $topKategoriInformasi,
            'penerimaanBerkasULT' => $penerimaanBerkasULTArr,
            'penerimaanBerkasNonULT' => $penerimaanBerkasNonULTArr,
            'jadwalKegiatan' => $jadwalKegiatanArr,
            'jadwalKegiatanPj' => $jadwalKegiatanPj,
        ]);
    }
}
