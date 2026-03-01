<?php

namespace App\Http\Controllers;

use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\JadwalKegiatan;
use App\Models\KategoriInformasi;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\LayananULT;
use App\Models\PenerimaanBerkasNonULT;
use App\Models\Pengaduan;
use App\Models\PengaduanKlasifikasiLayanan;
use App\Models\PengajuanAudiensi;
use App\Models\PJKegiatan;
use App\Models\PlatformPengaduan;
use App\Models\RekapitulasiAudiensi;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;

class DashboardController extends Controller
{
    private $currentUser;

    private $currentYear;

    public function index()
    {
        $this->currentUser = auth()->user();
        $this->currentYear = date('Y');

        return view('dashboard.index', [
            // Layanan ULT
            'dataPerBulan' => $this->getLayananULTPerBulan(),
            'klasifikasi_layanan_ult' => $this->getKlasifikasiLayananULT(),
            'topKlasifikasi' => $this->getTopKlasifikasiULT(),
            'timkerja_chart' => $this->getTimKerjaChart(),

            // Pengaduan / Layanan Informasi
            'pengaduan_bulanan' => $this->getPengaduanBulanan(),
            'pengaduan_per_jenis_bulanan' => $this->getPengaduanPerPlatform(),
            'kategori_tamu' => $this->getKategoriTamu(),
            'klasifikasi_layanan_pengaduan' => $this->getKlasifikasiLayananPengaduan(),
            'status_tindaklanjut_data' => $this->getStatusPengaduan(),
            'status_tindaklanjut_chart' => $this->getStatusTindakLanjut(),

            // Rekapitulasi Audiensi
            'rekapAudiensi' => $this->getRekapAudiensiPerBulan(),

            // Buku Register
            'bukuRegister' => $this->getBukuRegisterPerBulan(),
            'statusPermohonanBukuRegister' => $this->getStatusPermohonanBukuRegister(),
            'topKategoriInformasi' => $this->getTopKategoriInformasi(),

            // Penerimaan Berkas
            'penerimaanBerkasULT' => $this->getPenerimaanBerkasULT(),
            'penerimaanBerkasNonULT' => $this->getPenerimaanBerkasNonULT(),

            // Jadwal Kegiatan
            'jadwalKegiatan' => $this->getJadwalKegiatanPerBulan(),
            'jadwalKegiatanPj' => $this->getJadwalKegiatanByPJ(),
        ]);
    }

    // =============================================
    // HELPER METHODS
    // =============================================

    private function shouldFilterByUser($model)
    {
        return $model::where('userid', $this->currentUser->id)->exists();
    }

    private function toMonthlyArray($data)
    {
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[] = $data[$i] ?? 0;
        }

        return $result;
    }

    private function countPerMonth($collection, $dateField = 'created_at')
    {
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[] = $collection->filter(fn ($item) => $item->$dateField && $item->$dateField->month == $i
            )->count();
        }

        return $result;
    }

    private function mapStatusColors($labels, $colorMap)
    {
        return collect($labels)->map(fn ($s) => $colorMap[$s] ?? '#6c757d')->toArray();
    }

    // =============================================
    // LAYANAN ULT
    // =============================================

    private function getLayananULTPerBulan()
    {
        $filter = $this->shouldFilterByUser(LayananULT::class);

        $query = LayananULT::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal', $this->currentYear);

        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->toMonthlyArray($query->groupBy('bulan')->pluck('jumlah', 'bulan')->toArray());
    }

    private function getKlasifikasiLayananULT()
    {
        $filter = $this->shouldFilterByUser(LayananULT::class);
        $result = [];

        $klasifikasi = KlasifikasiLayanan::with(['layanan_ult' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])->get();

        foreach ($klasifikasi as $item) {
            $count = $item->layanan_ult->count();
            $nama = trim($item->nama_klasifikasi ?? '');
            if ($count > 0 && $nama !== '') {
                $result[] = ['nama_klasifikasi' => $nama, 'jumlah' => $count];
            }
        }

        usort($result, fn ($a, $b) => $b['jumlah'] - $a['jumlah']);

        return $result;
    }

    private function getTopKlasifikasiULT()
    {
        $data = $this->getKlasifikasiLayananULT();

        // Filter out items with empty nama_klasifikasi
        $filtered = array_filter($data, fn ($item) => ! empty(trim($item['nama_klasifikasi'] ?? '')));

        return array_slice(array_map(fn ($item) => (object) [
            'klasifikasi_layanan' => (object) ['nama_klasifikasi' => $item['nama_klasifikasi']],
            'total' => $item['jumlah'],
        ], $filtered), 0, 5);
    }

    private function getTimKerjaChart()
    {
        $filter = $this->shouldFilterByUser(LayananULT::class);
        $result = [];

        $timKerja = TimKerja::with(['layanan_ult' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])->get();

        foreach ($timKerja as $tim) {
            $count = $tim->layanan_ult->count();
            $nama = trim($tim->nama_tim ?? '');
            if ($count > 0 && $nama !== '') {
                $result[] = ['nama_tim' => $nama, 'jumlah' => $count];
            }
        }

        return $result;
    }

    // =============================================
    // PENGADUAN / LAYANAN INFORMASI
    // =============================================

    private function getPengaduanBulanan()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);

        $query = Pengaduan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', $this->currentYear);

        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->toMonthlyArray($query->groupBy('bulan')->pluck('jumlah', 'bulan')->toArray());
    }

    private function getPengaduanPerPlatform()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);
        $result = [];

        foreach (PlatformPengaduan::all() as $platform) {
            $query = Pengaduan::where('platformid', $platform->id)
                ->whereYear('created_at', $this->currentYear);

            if ($filter) {
                $query->where('userid', $this->currentUser->id);
            }

            $data = $query->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray();

            $result[] = ['jenis' => $platform->nama_platform, 'data' => $this->toMonthlyArray($data)];
        }

        return $result;
    }

    private function getKategoriTamu()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);

        return KategoriTamu::withCount(['pengaduan' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])
            ->orderByDesc('pengaduan_count')
            ->limit(5)
            ->get()
            ->filter(fn ($item) => ! empty($item->nama_kategori))
            ->map(fn ($item) => ['nama_kategori' => $item->nama_kategori ?? 'Tidak Diketahui', 'jumlah' => $item->pengaduan_count])
            ->values()
            ->toArray();
    }

    private function getKlasifikasiLayananPengaduan()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);
        $result = [];

        foreach (KlasifikasiLayanan::all() as $klasifikasi) {
            $query = PengaduanKlasifikasiLayanan::where('klasifikasilayananid', $klasifikasi->id);

            if ($filter) {
                $query->whereHas('pengaduan', fn ($q) => $q->where('userid', $this->currentUser->id));
            }

            $count = $query->count();
            $nama = trim($klasifikasi->nama_klasifikasi ?? '');
            if ($count > 0 && $nama !== '') {
                $result[] = ['nama_klasifikasi' => $nama, 'jumlah' => $count];
            }
        }

        usort($result, fn ($a, $b) => $b['jumlah'] - $a['jumlah']);

        return $result;
    }

    private function getStatusPengaduan()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);

        $data = StatusPengaduan::withCount(['pengaduan' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])->get();

        $labels = $data->pluck('nama_status_pengaduan')->toArray();
        $values = $data->pluck('pengaduan_count')->toArray();
        $colors = $this->mapStatusColors($labels, [
            'Tutup' => '#dc3545',
            'Buka' => '#32cf37',
        ]);

        return ['labels' => $labels, 'values' => $values, 'colors' => $colors];
    }

    private function getStatusTindakLanjut()
    {
        $filter = $this->shouldFilterByUser(Pengaduan::class);

        $data = StatusTindakLanjut::withCount(['pengaduan' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])->get();

        return [
            'labels' => $data->pluck('nama_status_tindaklanjut')->toArray(),
            'values' => $data->pluck('pengaduan_count')->toArray(),
        ];
    }

    // =============================================
    // REKAPITULASI AUDIENSI
    // =============================================

    private function getRekapAudiensiPerBulan()
    {
        $filter = $this->shouldFilterByUser(RekapitulasiAudiensi::class);

        $query = RekapitulasiAudiensi::whereYear('created_at', $this->currentYear);
        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->countPerMonth($query->get());
    }

    // =============================================
    // BUKU REGISTER
    // =============================================

    private function getBukuRegisterPerBulan()
    {
        $filter = $this->shouldFilterByUser(BukuRegisterPelayananInformasiPublik::class);

        $query = BukuRegisterPelayananInformasiPublik::whereYear('created_at', $this->currentYear);
        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->countPerMonth($query->get());
    }

    private function getStatusPermohonanBukuRegister()
    {
        $filter = $this->shouldFilterByUser(BukuRegisterPelayananInformasiPublik::class);

        $query = BukuRegisterPelayananInformasiPublik::selectRaw('status_permohonan, COUNT(*) as jumlah')
            ->whereNotNull('status_permohonan');

        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        $data = $query->groupBy('status_permohonan')->get();

        $labels = $data->pluck('status_permohonan')->toArray();
        $values = $data->pluck('jumlah')->toArray();
        $colors = $this->mapStatusColors($labels, [
            'Disetujui' => '#32cf37',
            'Ditolak' => '#dc3545',
        ]);

        return ['labels' => $labels, 'values' => $values, 'colors' => $colors];
    }

    private function getTopKategoriInformasi()
    {
        $filter = $this->shouldFilterByUser(BukuRegisterPelayananInformasiPublik::class);

        $data = KategoriInformasi::withCount(['buku_register' => function ($q) use ($filter) {
            if ($filter) {
                $q->where('userid', $this->currentUser->id);
            }
        }])
            ->having('buku_register_count', '>', 0)
            ->orderByDesc('buku_register_count')
            ->limit(10)
            ->get()
            ->filter(fn ($item) => ! empty(trim($item->nama_kategori_informasi ?? '')));

        return [
            'labels' => $data->pluck('nama_kategori_informasi')->values()->toArray(),
            'values' => $data->pluck('buku_register_count')->values()->toArray(),
        ];
    }

    // =============================================
    // PENERIMAAN BERKAS
    // =============================================

    private function getPenerimaanBerkasULT()
    {
        $filter = LayananULT::whereNotNull('status_penerimaan_berkas')
            ->where('status_penerimaan_berkas', 'Sudah Diterima')
            ->where('userid', $this->currentUser->id)
            ->exists();

        $query = LayananULT::whereNotNull('status_penerimaan_berkas')
            ->where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', $this->currentYear);

        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->toMonthlyArray(
            $query->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray()
        );
    }

    private function getPenerimaanBerkasNonULT()
    {
        $filter = PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
            ->where('userid', $this->currentUser->id)
            ->exists();

        $query = PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
            ->whereYear('created_at', $this->currentYear);

        if ($filter) {
            $query->where('userid', $this->currentUser->id);
        }

        return $this->toMonthlyArray(
            $query->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray()
        );
    }

    // =============================================
    // JADWAL KEGIATAN
    // =============================================

    private function getJadwalKegiatanPerBulan()
    {
        return $this->toMonthlyArray(
            JadwalKegiatan::whereYear('created_at', $this->currentYear)
                ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray()
        );
    }

    private function getJadwalKegiatanByPJ()
    {
        $result = ['labels' => [], 'values' => []];

        foreach (PJKegiatan::all() as $pj) {
            $nama = trim($pj->nama_pj ?? '');
            if (empty($nama)) {
                continue;
            }

            $count = JadwalKegiatan::where('pjkegiatanid', $pj->id)
                ->whereYear('created_at', $this->currentYear)
                ->count();

            if ($count > 0) {
                $result['labels'][] = $nama;
                $result['values'][] = $count;
            }
        }

        return $result;
    }
}
