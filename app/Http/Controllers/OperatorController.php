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

        // Data pengaduan bulanan (line chart)
        $pengaduan_bulanan = \App\Models\Pengaduan::where('userid', $userId)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();
        $layanan_bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $layanan_bulanan[] = $pengaduan_bulanan[$i] ?? 0;
        }

        // Data pengaduan per platform per bulan (line chart)
        $platformList = \App\Models\PlatformPengaduan::all();
        $layanan_per_jenis_bulanan = [];
        foreach ($platformList as $platform) {
            $data = \App\Models\Pengaduan::where('userid', $userId)
                ->where('platformid', $platform->id)
                ->whereYear('created_at', date('Y'))
                ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan')
                ->toArray();
            $layanan_per_jenis_bulanan[] = [
                'jenis' => $platform->nama_platform,
                'data' => array_map(fn($i) => $data[$i] ?? 0, range(1, 12))
            ];
        }

        // Top 5 kategori pelapor (bar chart)
        $kategori_pelapor = \App\Models\KategoriPelapor::withCount(['pengaduan' => function($q) use ($userId) {
                $q->where('userid', $userId);
            }])
            ->orderByDesc('pengaduan_count')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'nama_kategori' => $item->nama_kategori,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        // Pie chart status pengaduan (status_pengaduan)
        $status_layanan_data = \App\Models\StatusPengaduan::withCount(['pengaduan' => function($q) use ($userId) {
                $q->where('userid', $userId);
            }])
            ->get()
            ->map(fn($item) => [
                'status' => $item->nama_status_pengaduan,
                'jumlah' => $item->pengaduan_count
            ])
            ->toArray();

        // Pie chart status tindaklanjut
        $status_tindaklanjut_chart = \App\Models\StatusTindakLanjut::withCount(['pengaduan' => function($q) use ($userId) {
            $q->where('userid', $userId);
        }])
        ->get()
        ->map(fn($item) => [
            'status' => $item->nama_status_tindaklanjut ?? $item->nama_status ?? $item->status ?? '-',
            'jumlah' => $item->pengaduan_count
        ])
        ->toArray();

        // Total pengaduan user
        $layananCount = \App\Models\Pengaduan::where('userid', $userId)->count();

        // Sinkronisasi variabel untuk view operator-pengaduan.index
        return view('operator-pengaduan.index', [
            'pengaduan_bulanan' => $layanan_bulanan,
            'pengaduan_per_jenis_bulanan' => $layanan_per_jenis_bulanan,
            'kategori_pelapor' => $kategori_pelapor,
            'status_tindaklanjut_data' => $status_layanan_data,
            'status_tindaklanjut_chart' => $status_tindaklanjut_chart,
        ]);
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
