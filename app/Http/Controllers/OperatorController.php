<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id();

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

        return view('operator-layanan.index', compact('layananCount', 'layanan_bulanan', 'layanan_per_jenis_bulanan', 'kategori_pelapor', 'status_layanan_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
