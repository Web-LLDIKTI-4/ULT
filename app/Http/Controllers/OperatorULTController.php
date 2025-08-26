<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperatorULTController extends Controller
{
    public function index()
    {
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

        return view('operator-ult.index', compact(
            'layananULT',
            'dataPerBulan',
            'topKlasifikasi',
            'countTimKerja',
            'timkerja_chart'
        ));
    }
}
