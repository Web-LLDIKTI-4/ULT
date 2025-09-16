<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KabagController extends Controller
{
    public function index() {
        // ULT
        // Count data per bulan (Jan–Des tahun berjalan)
        $year = date('Y');
        $dataPerBulanRaw = \App\Models\LayananULT::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy('bulan')
            ->get();
        $dataPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $found = $dataPerBulanRaw->firstWhere('bulan', $m);
            $dataPerBulan[] = $found ? $found->total : 0;
        }

        // 5 klasifikasi_layanan tertinggi
        $topKlasifikasi = \App\Models\LayananULT::select('klasifikasilayananid')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('klasifikasilayananid')
            ->orderByDesc('total')
            ->with('klasifikasi_layanan')
            ->limit(5)
            ->get();

        // Count keseluruhan tim kerja
        $countTimKerja = \App\Models\LayananULT::distinct('timkerjaid')->count('timkerjaid');

        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja'])->get();

        // Data jumlah layanan per tim kerja untuk chart horizontal
        $timkerja_chart = \App\Models\TimKerja::withCount(['layanan_ult as jumlah' => function($q) use ($year) {
            $q->whereYear('created_at', $year);
        }])->get()->map(function($item) {
            return [
                'nama_tim' => $item->nama_tim,
                'jumlah' => $item->jumlah
            ];
        });

        // Semua Layanan
        // Ambil jumlah layanan yang dibuat oleh user yang login
        $layananCount = \App\Models\Layanan::count();

        // Ambil 5 kategori pelapor terbanyak dari layanan milik user yang login
        $kategori_pelapor = \App\Models\Layanan::selectRaw('kategoripelaporid, COUNT(*) as jumlah')
            ->groupBy('kategoripelaporid')
            ->orderByDesc('jumlah')
            ->take(5)
            ->get()
            ->map(function($item) {
            return [
                'nama_kategori' => optional(\App\Models\KategoriPelapor::find($item->kategoripelaporid))->nama_kategori ?? '-',
                'jumlah' => $item->jumlah
            ];
            });

        $year = date('Y');
        $layanan_bulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthStr = str_pad($m, 2, '0', STR_PAD_LEFT);
            $count = \App\Models\Layanan::whereYear('created_at', $year)
                ->whereMonth('created_at', $monthStr)
                ->count();
            $layanan_bulanan[] = $count;
        }

        // Ambil data layanan per jenis untuk grafik
        $layanan_per_jenis_bulanan = \App\Models\Layanan::selectRaw('jenispelayananid, MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', $year)
            ->groupBy('jenispelayananid', 'bulan')
            ->get()
            ->groupBy('jenispelayananid')
            ->map(function($items, $jenispelayananid) {
            $data = array_fill(1, 12, 0);
            foreach ($items as $item) {
                $data[(int)$item->bulan] = $item->jumlah;
            }
            $jenis = optional(\App\Models\JenisPelayanan::find($jenispelayananid))->nama_jenis_pelayanan ?? '-';
            return [
                'jenis' => $jenis,
                'data' => array_values($data)
            ];
            })
            ->values();

        // Ambil jumlah status layanan untuk pie chart
        $status_layanan_data = \App\Models\Layanan::selectRaw('statuslayananid, COUNT(*) as jumlah')
            ->groupBy('statuslayananid')
            ->get()
            ->map(function($item) {
                $status = optional(\App\Models\StatusLayanan::find($item->statuslayananid))->nama_status ?? '-';
                return [
                    'status' => $status,
                    'jumlah' => $item->jumlah
                ];
            });

        return view('kabag.index', compact(
            'layananULT',
            'dataPerBulan',
            'topKlasifikasi',
            'countTimKerja',
            'timkerja_chart',
            'layananCount', 'layanan_bulanan', 'layanan_per_jenis_bulanan', 'kategori_pelapor', 'status_layanan_data'
        ));
    }
}
