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
        $setting = \App\Models\Settings::first();

        // Ambil jumlah layanan yang dibuat oleh user yang login
        $layananCount = \App\Models\Layanan::where('userid', $userId)->count();

        // Ambil 5 kategori pelapor terbanyak dari layanan milik user yang login
        $kategori_pelapor = \App\Models\Layanan::where('userid', $userId)
            ->selectRaw('kategoripelaporid, COUNT(*) as jumlah')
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

        return view('operator.index', compact('setting', 'layananCount', 'layanan_bulanan', 'kategori_pelapor', 'status_layanan_data'));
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
