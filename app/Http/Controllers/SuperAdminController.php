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
        $setting = \App\Models\Settings::first();

        // Controller (Superadmin)
        $year = date('Y');
        $layanan_bulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $count = \App\Models\Layanan::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->count();
            $layanan_bulanan[] = $count;
        }

        $kategori = \App\Models\KategoriPelapor::selectRaw('kategori_pelapor.id, kategori_pelapor.nama_kategori, COUNT(layanan.id) as jumlah')
            ->leftJoin('layanan', 'kategori_pelapor.id', '=', 'layanan.kategoripelaporid')
            ->groupBy('kategori_pelapor.id', 'kategori_pelapor.nama_kategori')
            ->orderByDesc('jumlah')
            ->take(5)
            ->get();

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

        $pengajuan = \App\Models\PengajuanAudiensi::all();

        return view('superadmin.index', compact('setting', 'layanan_bulanan', 'kategori', 'status_layanan_data', 'pengajuan'));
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
