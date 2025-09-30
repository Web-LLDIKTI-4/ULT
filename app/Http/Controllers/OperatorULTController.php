<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperatorULTController extends Controller
{
    public function index()
    {
        $userid = auth()->id();

        // Data layanan ULT per bulan (line chart)
        $dataPerBulan = \App\Models\LayananULT::where('userid', $userid)
            ->selectRaw('MONTH(tanggal_masuk) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal_masuk', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $dataPerBulanArr = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataPerBulanArr[] = $dataPerBulan[$i] ?? 0;
        }

        // Top 5 jenis layanan (bar chart)
        $topKlasifikasi = \App\Models\LayananULT::where('userid', $userid)->select('klasifikasilayananid')
            ->selectRaw('COUNT(*) as total')
            ->with('klasifikasi_layanan')
            ->groupBy('klasifikasilayananid')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Bar chart layanan per tim kerja
        $timkerja_chart = \App\Models\LayananULT::where('userid', $userid)->select('timkerjaid')
            ->selectRaw('COUNT(*) as jumlah')
            ->with('tim_kerja')
            ->groupBy('timkerjaid')
            ->get()
            ->map(fn($item) => [
                'nama_tim' => $item->tim_kerja->nama_tim ?? '-',
                'jumlah' => $item->jumlah
            ])
            ->toArray();

        return view('operator-ult.index', [
            'dataPerBulan' => $dataPerBulanArr,
            'topKlasifikasi' => $topKlasifikasi,
            'timkerja_chart' => $timkerja_chart
        ]);
    }
}
