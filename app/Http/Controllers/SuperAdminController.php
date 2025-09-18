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
        // Contoh data, sesuaikan dengan query Anda
        $pengaduan_bulanan = \App\Models\Pengaduan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();

        // Pastikan array 12 bulan
        $layananBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $layananBulanan[] = $pengaduan_bulanan[$i] ?? 0;
        }

        // Contoh: Data per jenis pelayanan per bulan
        $jenisList = \App\Models\PlatformPengaduan::all();
        $pengaduan_per_jenis_bulanan = [];
        foreach ($jenisList as $jenis) {
            $data = \App\Models\Pengaduan::where('platformid', $jenis->id)
                ->whereYear('created_at', date('Y'))
                ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray();

            $pengaduan_per_jenis_bulanan[] = [
                'jenis' => $jenis->nama,
                'data' => array_map(fn($i) => $data[$i] ?? 0, range(1, 12))
            ];
        }

        // Top 5 kategori pelapor
        $kategori_pelapor = \App\Models\KategoriPelapor::select('nama_kategori')
            ->withCount('pengaduan')
            ->orderByDesc('pengaduan_count')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'nama_kategori' => $item->nama_kategori,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        // Status tindak lanjut (pie chart)
        $status_tindaklanjut_data = \App\Models\StatusTindakLanjut::withCount('pengaduan')
            ->get()
            ->map(fn($item) => [
                'status' => $item->nama_status,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        return view('superadmin.index', [
            'pengaduan_bulanan' => $layananBulanan,
            'pengaduan_per_jenis_bulanan' => $pengaduan_per_jenis_bulanan,
            'kategori_pelapor' => $kategori_pelapor,
            'status_tindaklanjut_data' => $status_tindaklanjut_data,
        ]);
    }
}
