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
                    $mergedNumbers = $queuesLocal->pluck('number')->toArray();
                    
                    $additionalQueues = collect($queuesProduction)->filter(function($queue) use ($mergedNumbers) {
                        return !in_array($queue['number'], $mergedNumbers);
                    });

                    if ($additionalQueues->isNotEmpty()) {
                        // Convert array to Queue model instances
                        $additionalQueues = $additionalQueues->map(function($q) {
                            $queueModel = new \App\Models\Queue();
                            $queueModel->id = $q['id'];
                            $queueModel->number = $q['number'];
                            $queueModel->counterid = $q['counterid'];
                            $queueModel->status = $q['status'];
                            $queueModel->called_at = $q['called_at'];
                            $queueModel->served_at = $q['served_at'] ?? null;
                            $queueModel->finished_at = $q['finished_at'];
                            $queueModel->created_at = $q['created_at'];
                            $queueModel->updated_at = $q['updated_at'];
                            $queueModel->exists = true;
                            
                            // Load counter relation if exists
                            if ($q['counterid']) {
                                $counter = \App\Models\Counter::find($q['counterid']);
                                $queueModel->setRelation('counter', $counter);
                            }
                            
                            return $queueModel;
                        });
                        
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
