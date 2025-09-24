<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Data pengaduan bulanan (line chart)
        $pengaduan_bulanan = \App\Models\Pengaduan::selectRaw('MONTH(tanggal_pengaduan) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal_pengaduan', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $layananBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $layananBulanan[] = $pengaduan_bulanan[$i] ?? 0;
        }

        // Data pengaduan per platform per bulan (line chart)
        $platformList = \App\Models\PlatformPengaduan::all();
        $pengaduan_per_jenis_bulanan = [];
        foreach ($platformList as $platform) {
            $data = \App\Models\Pengaduan::where('platformid', $platform->id)
                ->whereYear('tanggal_pengaduan', date('Y'))
                ->selectRaw('MONTH(tanggal_pengaduan) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray();
            $pengaduan_per_jenis_bulanan[] = [
                'jenis' => $platform->nama_platform,
                'data' => array_map(fn($i) => $data[$i] ?? 0, range(1, 12))
            ];
        }

        // Top 5 kategori pelapor (bar chart)
        $kategori_pelapor = \App\Models\KategoriPelapor::withCount('pengaduan')
            ->orderByDesc('pengaduan_count')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'nama_kategori' => $item->nama_kategori,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        // Pie chart status pengaduan (status_pengaduan)
        $status_pengaduan_data = \App\Models\StatusPengaduan::withCount('pengaduan')
            ->get()
            ->map(fn($item) => [
                'status' => $item->nama_status_pengaduan,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        // Data layanan ULT per bulan (line chart)
        $dataPerBulan = \App\Models\LayananULT::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $dataPerBulanArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataPerBulanArr[] = $dataPerBulan[$i] ?? 0;
        }

        // Top 5 jenis layanan (bar chart)
        $topKlasifikasi = \App\Models\LayananULT::select('klasifikasilayananid')
            ->selectRaw('COUNT(*) as total')
            ->with('klasifikasi_layanan')
            ->groupBy('klasifikasilayananid')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Bar chart layanan per tim kerja
        $timkerja_chart = \App\Models\LayananULT::select('timkerjaid')
            ->selectRaw('COUNT(*) as jumlah')
            ->with('tim_kerja')
            ->groupBy('timkerjaid')
            ->get()
            ->map(fn($item) => [
                'nama_tim' => $item->tim_kerja->nama_tim ?? '-',
                'jumlah' => $item->jumlah
            ])
            ->toArray();

        // Data pengajuan audiensi (untuk chart pengajuan)
        $pengajuan = \App\Models\PengajuanAudiensi::select('status', 'created_at')
            ->where('status', '!=', 'draft')
            ->whereYear('created_at', date('Y'))
            ->get();

        return view('superadmin.index', [
            'pengaduan_bulanan' => $layananBulanan,
            'pengaduan_per_jenis_bulanan' => $pengaduan_per_jenis_bulanan,
            'kategori_pelapor' => $kategori_pelapor,
            'status_tindaklanjut_data' => $status_pengaduan_data,
            'dataPerBulan' => $dataPerBulanArr,
            'topKlasifikasi' => $topKlasifikasi,
            'timkerja_chart' => $timkerja_chart,
            'pengajuan' => $pengajuan,
        ]);
    }
}
