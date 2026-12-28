<?php

namespace App\Http\Controllers;

use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\JadwalKegiatan;
use App\Models\KategoriInformasi;
use App\Models\KlasifikasiLayanan;
use App\Models\LayananULT;
use App\Models\PenerimaanBerkasNonULT;
use App\Models\Pengaduan;
use App\Models\PJKegiatan;
use App\Models\PlatformPengaduan;
use App\Models\RekapitulasiAudiensi;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private $currentYear;

    public function index()
    {
        $this->currentYear = date('Y');

        $tampil = auth()->user()->dashboardTampil();

        return view('dashboard.index', compact('tampil') + collect($tampil)
            ->mapWithKeys(fn ($menu) => $this->dataMenu($menu))
            ->all());
    }

    /** Data dashboard per menu, dihitung hanya untuk yang ditampilkan */
    private function dataMenu(string $menu): array
    {
        return match ($menu) {
            'manage-ult' => [
                'dataPerBulan' => $this->getLayananULTPerBulan(),
                'klasifikasi_layanan_ult' => $this->getKlasifikasiLayananULT(),
                'topKlasifikasi' => $this->getTopKlasifikasiULT(),
                'timkerja_chart' => $this->getTimKerjaChart(),
            ],
            'manage-pengaduan' => [
                'pengaduan_bulanan' => $this->getPengaduanBulanan(),
                'pengaduan_per_jenis_bulanan' => $this->getPengaduanPerPlatform(),
                'klasifikasi_layanan_pengaduan' => $this->getKlasifikasiLayananPengaduan(),
                'status_tindaklanjut_data' => $this->getStatusPengaduan(),
                'status_tindaklanjut_chart' => $this->getStatusTindakLanjut(),
            ],
            'manage-rekapitulasi-audiensi' => ['rekapAudiensi' => $this->getRekapAudiensiPerBulan()],
            'manage-buku-register-pelayanan-informasi-publik' => [
                'bukuRegister' => $this->getBukuRegisterPerBulan(),
                'statusPermohonanBukuRegister' => $this->getStatusPermohonanBukuRegister(),
                'topKategoriInformasi' => $this->getTopKategoriInformasi(),
            ],
            'manage-penerimaan-berkas-ult' => ['penerimaanBerkasULT' => $this->getPenerimaanBerkasULT()],
            'manage-penerimaan-berkas-non-ult' => ['penerimaanBerkasNonULT' => $this->getPenerimaanBerkasNonULT()],
            'manage-jadwal-kegiatan' => [
                'jadwalKegiatan' => $this->getJadwalKegiatanPerBulan(),
                'jadwalKegiatanPj' => $this->getJadwalKegiatanByPJ(),
            ],
            default => [],
        };
    }

    // =============================================
    // HELPER METHODS
    // =============================================

    /** Jumlah data per bulan (Januari-Desember) pada tahun berjalan */
    private function hitungPerBulan(Builder $query, string $kolom = 'created_at'): array
    {
        $jumlah = $query->whereYear($kolom, $this->currentYear)
            ->selectRaw("MONTH($kolom) as bulan, COUNT(*) as jumlah")
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        return array_map(fn ($bulan) => $jumlah[$bulan] ?? 0, range(1, 12));
    }

    /** Daftar nama dan jumlah, tanpa yang kosong */
    private function ringkasJumlah(Collection $items, string $kolomNama, string $kolomJumlah): array
    {
        return $items
            ->map(fn ($item) => [$kolomNama => trim($item->{$kolomNama} ?? ''), 'jumlah' => $item->{$kolomJumlah}])
            ->filter(fn ($item) => $item['jumlah'] > 0 && $item[$kolomNama] !== '')
            ->values()
            ->toArray();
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
        return $this->hitungPerBulan(LayananULT::query(), 'tanggal');
    }

    private function getKlasifikasiLayananULT()
    {
        return $this->ringkasJumlah(
            KlasifikasiLayanan::withCount('layanan_ult')->orderByDesc('layanan_ult_count')->get(),
            'nama_klasifikasi',
            'layanan_ult_count'
        );
    }

    private function getTopKlasifikasiULT()
    {
        return array_map(fn ($item) => (object) [
            'klasifikasi_layanan' => (object) ['nama_klasifikasi' => $item['nama_klasifikasi']],
            'total' => $item['jumlah'],
        ], array_slice($this->getKlasifikasiLayananULT(), 0, 5));
    }

    private function getTimKerjaChart()
    {
        return $this->ringkasJumlah(TimKerja::withCount('layanan_ult')->get(), 'nama_tim', 'layanan_ult_count');
    }

    // =============================================
    // PENGADUAN / LAYANAN INFORMASI
    // =============================================

    private function getPengaduanBulanan()
    {
        return $this->hitungPerBulan(Pengaduan::query());
    }

    private function getPengaduanPerPlatform()
    {
        return PlatformPengaduan::all()
            ->map(fn ($platform) => [
                'jenis' => $platform->nama_platform,
                'data' => $this->hitungPerBulan(Pengaduan::where('platformid', $platform->id)),
            ])
            ->all();
    }

    private function getKlasifikasiLayananPengaduan()
    {
        return $this->ringkasJumlah(
            KlasifikasiLayanan::withCount('pengaduan')->orderByDesc('pengaduan_count')->get(),
            'nama_klasifikasi',
            'pengaduan_count'
        );
    }

    private function getStatusPengaduan()
    {
        $data = StatusPengaduan::withCount('pengaduan')->get();
        $labels = $data->pluck('nama_status_pengaduan')->toArray();

        return [
            'labels' => $labels,
            'values' => $data->pluck('pengaduan_count')->toArray(),
            'colors' => $this->mapStatusColors($labels, [
                'Tutup' => '#dc3545',
                'Ditutup' => '#dc3545',
                'Buka' => '#32cf37',
                'Dibuka' => '#32cf37',
            ]),
        ];
    }

    private function getStatusTindakLanjut()
    {
        $data = StatusTindakLanjut::withCount('pengaduan')->get();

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
        return $this->hitungPerBulan(RekapitulasiAudiensi::query());
    }

    // =============================================
    // BUKU REGISTER
    // =============================================

    private function getBukuRegisterPerBulan()
    {
        return $this->hitungPerBulan(BukuRegisterPelayananInformasiPublik::query());
    }

    private function getStatusPermohonanBukuRegister()
    {
        $data = BukuRegisterPelayananInformasiPublik::selectRaw('status_permohonan, COUNT(*) as jumlah')
            ->whereNotNull('status_permohonan')
            ->groupBy('status_permohonan')
            ->get();
        $labels = $data->pluck('status_permohonan')->toArray();

        return [
            'labels' => $labels,
            'values' => $data->pluck('jumlah')->toArray(),
            'colors' => $this->mapStatusColors($labels, [
                'Disetujui' => '#32cf37',
                'Ditolak' => '#dc3545',
            ]),
        ];
    }

    private function getTopKategoriInformasi()
    {
        $data = KategoriInformasi::withCount('buku_register')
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
        return $this->hitungPerBulan(LayananULT::where('status_penerimaan_berkas', 'Sudah Diterima'));
    }

    private function getPenerimaanBerkasNonULT()
    {
        $user = auth()->user();

        // Aturan sama dengan daftar Berkas Non ULT
        return $this->hitungPerBulan(
            PenerimaanBerkasNonULT::where('status_penerimaan_berkas', 'Sudah Diterima')
                ->when(! $user->hasPermission('manage-penerimaan-berkas-ult'), fn ($query) => $query->where('userid', $user->id))
        );
    }

    // =============================================
    // JADWAL KEGIATAN
    // =============================================

    private function getJadwalKegiatanPerBulan()
    {
        return $this->hitungPerBulan(JadwalKegiatan::query());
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
