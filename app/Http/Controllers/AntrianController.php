<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use App\Services\ProductionApiClient;

class AntrianController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient();
    }

    public function index(Request $request)
    {
        // Ambil data dari lokal database
        $queuesLocal = \App\Models\Queue::whereDate('created_at', now()->toDateString())
            ->orderBy('created_at', 'desc')
            ->with('counter.user')
            ->get();

        // Coba ambil data dari production via API
        $queues = $queuesLocal;
        
        if ($this->productionApi->isEnabled()) {
            try {
                $queuesProduction = $this->productionApi->getQueues(now()->toDateString());

                if (!empty($queuesProduction)) {
                    // Merge data (unique by number, prioritas lokal)
                    $mergedNumbers = $queuesLocal->pluck('number');
                    $additionalQueues = collect($queuesProduction)->filter(function($queue) use ($mergedNumbers) {
                        return !$mergedNumbers->contains($queue['number']);
                    });

                    if ($additionalQueues->isNotEmpty()) {
                        $queues = $queuesLocal->merge($additionalQueues);
                    }
                }
            } catch (\Exception $e) {
                // Jika production gagal, tetap gunakan data lokal
                \Log::warning('Failed to fetch from production: ' . $e->getMessage());
            }
        }

        return view('antrian.index', compact('queues'));
    }

    public function destroy($id)
    {
        $queue = \App\Models\Queue::findOrFail($id);
        $queue->delete();

        return back()->with('success', 'Data antrian berhasil dihapus.');
    }

    public function status ($id) {
        $status = \App\Models\Queue::where('id', $id)
            ->where('status', '!=', 'waiting')
            ->exists();
        
        return view('antrian.status', compact('status'));
    }
}
