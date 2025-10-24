<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Check user role untuk filtering data
        $currentUser = auth()->user();
        $isAdminOrSuperAdmin = in_array($currentUser->roleid, [1, 5, 7]); // 1: SUPERADMIN, 5: KABAG, 7: ADMIN OPERATOR PENGADUAN DAN ULT

        // Data pengaduan bulanan (line chart)
        $pengaduanQuery = \App\Models\Pengaduan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', date('Y'));

        if (! $isAdminOrSuperAdmin) {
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

            if (! $isAdminOrSuperAdmin) {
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
        $kategoriQuery = \App\Models\KategoriTamu::withCount(['pengaduan' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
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

        // Pie chart status pengaduan (status_pengaduan)
        $status_layanan_data = \App\Models\StatusPengaduan::withCount(['pengaduan' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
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
        $status_tindaklanjut_chart = \App\Models\StatusTindakLanjut::withCount(['pengaduan' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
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
        $layananULTQuery = \App\Models\LayananULT::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal', date('Y'));

        if (! $isAdminOrSuperAdmin) {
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

        // Top 5 jenis layanan (bar chart) - menggunakan relasi many-to-many
        $topKlasifikasiData = [];
        $klasifikasiLayanan = \App\Models\KlasifikasiLayanan::with(['layanan_ult' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
                $query->where('userid', $currentUser->id);
            }
        }])->get();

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
        $timKerja = \App\Models\TimKerja::with(['layanan_ult' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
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
        $pengajuanQuery = \App\Models\PengajuanAudiensi::select('status', 'created_at')
            ->where('status', '!=', 'draft')
            ->whereYear('created_at', date('Y'));

        if (! $isAdminOrSuperAdmin) {
            $pengajuanQuery->where('userid', $currentUser->id);
        }

        $pengajuan = $pengajuanQuery->get();

        // Data rekapitulasi audiensi (untuk chart)
        $rekapAudiensiQuery = \App\Models\RekapitulasiAudiensi::whereYear('created_at', date('Y'));

        if (! $isAdminOrSuperAdmin) {
            $rekapAudiensiQuery->where('userid', $currentUser->id);
        }

        $rekapAudiensi = $rekapAudiensiQuery->get();

        // Data buku register pelayanan informasi publik (untuk chart)
        $bukuRegisterQuery = \App\Models\BukuRegisterPelayananInformasiPublik::whereYear('created_at', date('Y'));

        if (! $isAdminOrSuperAdmin) {
            $bukuRegisterQuery->where('userid', $currentUser->id);
        }

        $bukuRegister = $bukuRegisterQuery->get();

        // Top 10 kategori informasi terbanyak (horizontal bar chart)
        $topKategoriInformasiQuery = \App\Models\KategoriInformasi::withCount(['buku_register' => function ($query) use ($isAdminOrSuperAdmin, $currentUser) {
            if (! $isAdminOrSuperAdmin) {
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

        // Data penerimaan berkas ULT per bulan (line chart)
        $penerimaanBerkasULTQuery = \App\Models\LayananULT::whereNotNull('status_penerimaan_berkas')
            ->where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', date('Y'));

        if (! $currentUser->roleid != 1 && ! auth()->user()->hasPermission('manage-penerimaan-berkas-ult')) {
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
        $penerimaanBerkasNonULTQuery = \App\Models\PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', date('Y'));

        // Hanya role id 1 (SUPERADMIN) atau yang memiliki permission yang bisa melihat semua data
        if ($currentUser->roleid != 1 && ! auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult')) {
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

        return view('dashboard.index', [
            'pengaduan_bulanan' => $layanan_bulanan,
            'pengaduan_per_jenis_bulanan' => $layanan_per_jenis_bulanan,
            'kategori_tamu' => $kategori_tamu,
            'status_tindaklanjut_data' => $status_layanan_data,
            'status_tindaklanjut_chart' => $status_tindaklanjut_chart,
            'dataPerBulan' => $dataPerBulanArr,
            'topKlasifikasi' => $topKlasifikasi,
            'timkerja_chart' => $timkerja_chart,
            'pengajuan' => $pengajuan,
            'rekapAudiensi' => $rekapAudiensi,
            'bukuRegister' => $bukuRegister,
            'topKategoriInformasi' => $topKategoriInformasi,
            'penerimaanBerkasULT' => $penerimaanBerkasULTArr,
            'penerimaanBerkasNonULT' => $penerimaanBerkasNonULTArr,
        ]);
    }
}
