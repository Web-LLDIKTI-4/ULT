<?php

namespace App\Http\Controllers;

use App\Exceptions\ProductionApiException;
use App\Exports\AntrianExport;
use App\Models\LogPengguna;
use App\Models\Queue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Services\ProductionApiClient;
use Yajra\DataTables\Facades\DataTables;

class AntrianController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient();
    }

    public function index(Request $request)
    {
        $setting = \App\Models\Settings::first();

        $currentYear = now()->year;
        $dariProduction = $this->productionApi->isEnabled();

        try {
            $oldest = Queue::sumber()->min('created_at');
        } catch (ProductionApiException) {
            $oldest = null; // halaman tetap terbuka, pesan error tampil di tabel
        }

        $oldestYear = $oldest ? min(\Carbon\Carbon::parse($oldest)->year, $currentYear) : $currentYear;

        // Tahun terbaru paling atas
        $tahun = range($currentYear, $oldestYear);
        $periode_options = ['ALL' => 'ALL'] + array_combine($tahun, $tahun);

        $bulan_options = [];
        foreach (range(1, 12) as $bulan) {
            $bulan_options[$bulan] = \Carbon\Carbon::create($currentYear, $bulan, 1)->translatedFormat('F');
        }

        return view('antrian.index', compact('setting', 'dariProduction', 'periode_options', 'bulan_options'));
    }

    public function getData(Request $request)
    {
        $dataTable = DataTables::eloquent(Queue::sumber()->periode($request->input('filter_col_periode'), $request->input('filter_col_bulan')))
            ->filter(fn ($query) => $query->cari($request->input('search.value')))
            ->order(fn ($query) => $this->urutkan($query, $request))
            ->addIndexColumn()
            ->editColumn('number', function ($row) {
                return $row->number ?? '-';
            })
            ->editColumn('called_at', function ($row) {
                return $row->called_at ? \Carbon\Carbon::parse($row->called_at)->translatedFormat('d F Y, H:i').' WIB' : '';
            })
            ->editColumn('finished_at', function ($row) {
                return $row->finished_at ? \Carbon\Carbon::parse($row->finished_at)->translatedFormat('d F Y, H:i').' WIB' : '';
            })
            ->editColumn('created_at', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y, H:i').' WIB';
            })
            ->addColumn('status_display', function ($row) {
                $warna = ['waiting' => 'bg-warning', 'served' => 'bg-info', 'finished' => 'bg-primary'][$row->status] ?? 'bg-secondary';

                return '<span class="badge '.$warna.'">'.(Queue::STATUS[$row->status] ?? '-').'</span>';
            })
            ->addColumn('action', fn ($row) => view('components.button-control-data', [
                'item' => $row,
                'prefixRoute' => 'antrian',
                'accessName' => 'manage-antrian',
                'useDataAttribute' => true,
            ])->render())
            ->rawColumns(['status_display', 'action']);

        try {
            return $dataTable->make(true);
        } catch (ProductionApiException $e) {
            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /** Urutan kolom pilihan pengguna, lalu yang terbaru dicetak */
    private function urutkan(Builder $query, Request $request): void
    {
        $kolom = (array) $request->input('columns');

        foreach ((array) $request->input('order') as $order) {
            $nama = data_get($kolom, data_get($order, 'column').'.name');

            if (in_array($nama, ['number', 'called_at', 'finished_at', 'created_at', 'status'], true)) {
                $query->orderBy($nama, data_get($order, 'dir') === 'desc' ? 'desc' : 'asc');
            }
        }

        $query->orderByDesc('created_at')->orderByDesc('id');
    }

    /** Export semua antrian sesuai filter dan pencarian yang tampil */
    public function export(Request $request)
    {
        try {
            $file = (new AntrianExport($request->only(['filter_col_periode', 'filter_col_bulan', 'query'])))
                ->download('data_antrian_'.now()->format('d-m-Y-His').'.xlsx');
        } catch (ProductionApiException $e) {
            return back()->with('error', 'Export gagal: '.$e->getMessage());
        }

        $this->catatLog($request, 'Berhasil Meng Export Data Antrian', 'Berhasil Meng Export Data Antrian.');

        return $file;
    }

    /** Hapus satu antrian dari sumber yang sama dengan tabel */
    public function destroy(Request $request, $id)
    {
        try {
            $antrian = Queue::sumber()->find($id);

            if (! $antrian) {
                return response()->json(['message' => 'Data antrian tidak ditemukan atau sudah dihapus.'], 404);
            }

            $antrian->delete();
        } catch (ProductionApiException $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }

        $this->catatLog($request, 'Berhasil Menghapus Data Antrian', "Berhasil menghapus antrian {$antrian->number} tanggal {$antrian->created_at->format('d-m-Y H:i')}.");

        return response()->json(['message' => "Antrian {$antrian->number} berhasil dihapus."]);
    }

    private function catatLog(Request $request, string $aktivitas, string $keterangan): void
    {
        LogPengguna::create([
            'userid' => $request->user()->id,
            'aktivitas' => $aktivitas,
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => $keterangan,
        ]);
    }
}
