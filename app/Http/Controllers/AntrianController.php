<?php

namespace App\Http\Controllers;

use App\Exceptions\ProductionApiException;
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
            $oldest = $this->antrian()->min('created_at');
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
        $dataTable = DataTables::eloquent($this->filterPeriode($this->antrian(), $request))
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
                if ($row->status === 'waiting') {
                    return '<span class="badge bg-warning">Sedang Menunggu</span>';
                } elseif ($row->status === 'served') {
                    return '<span class="badge bg-info">Sedang Dipanggil</span>';
                } elseif ($row->status === 'finished') {
                    return '<span class="badge bg-primary">Selesai</span>';
                }
                return '<span class="badge bg-secondary">-</span>';
            })
            ->filterColumn('number', function ($query, $keyword) {
                $query->where('number', 'like', "%{$keyword}%");
            })
            ->rawColumns(['status_display'])
            ->smart(false);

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

    /** Antrian dari production bila sync aktif, selain itu dari database lokal */
    private function antrian(): Builder
    {
        return $this->productionApi->isEnabled() ? Queue::on('production_api') : Queue::query();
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

    /** Filter periode: kosong/tidak valid = hari ini, ALL = semua tahun, angka = tahun. Bulan opsional. */
    private function filterPeriode(Builder $query, Request $request): Builder
    {
        $periode = $request->input('filter_col_periode');
        $tahun = filter_var($periode, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1970, 'max_range' => 9999]]);

        if ($periode !== 'ALL' && $tahun === false) {
            return $query->whereDate('created_at', now()->toDateString());
        }

        $bulan = filter_var($request->input('filter_col_bulan'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);

        return $query
            ->when($tahun !== false, fn ($q) => $q->whereYear('created_at', $tahun))
            ->when($bulan !== false, fn ($q) => $q->whereMonth('created_at', $bulan));
    }

    public function destroy($id)
    {
        $queue = Queue::findOrFail($id);
        $queue->delete();

        return back()->with('success', 'Data antrian berhasil dihapus.');
    }
}
