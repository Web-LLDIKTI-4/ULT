<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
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
        return view('antrian.index', compact('setting'));
    }

    public function getData(Request $request)
    {
        // Ambil data dari lokal database
        $queuesLocal = \App\Models\Queue::whereDate('created_at', now()->toDateString())
            ->orderBy('created_at', 'desc')
            ->with('counter.user');

        // Coba ambil data dari production via API
        $queues = $queuesLocal;
        
        if ($this->productionApi->isEnabled()) {
            try {
                $queuesProduction = $this->productionApi->getQueues(now()->toDateString());

                if (!empty($queuesProduction)) {
                    // Note: Untuk production API, kita perlu handle secara berbeda
                    // karena DataTables bekerja dengan Eloquent query
                    // Untuk saat ini kita gunakan data lokal saja
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to fetch from production: ' . $e->getMessage());
            }
        }

        // Order by created_at descending (newest first) by default
        $query->orderByDesc('created_at');

        return DataTables::eloquent($queues)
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
            ->smart(false)
            ->make(true);
    }

    public function destroy($id)
    {
        $queue = \App\Models\Queue::findOrFail($id);
        $queue->delete();

        return back()->with('success', 'Data antrian berhasil dihapus.');
    }
}
