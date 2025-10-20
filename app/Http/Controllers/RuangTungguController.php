<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Services\ProductionApiClient;
use Illuminate\Support\Facades\Log;

class RuangTungguController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient;
    }

    public function index()
    {
        // Ambil data counter dari lokal
        $lokets = \App\Models\Counter::with([
            'user',
            'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
            },
        ])
            ->get();

        // Coba ambil data tambahan dari production via API
        if ($this->productionApi->isEnabled()) {
            try {
                $productionQueues = $this->productionApi->getQueues(now()->toDateString());

                if (! empty($productionQueues)) {
                    // Merge queue dari production ke loket
                    foreach ($lokets as $loket) {
                        $localQueueNumbers = $loket->queues->pluck('number');
                        $additionalQueues = collect($productionQueues)->filter(function ($queue) use ($localQueueNumbers, $loket) {
                            return $queue['counterid'] == $loket->id && ! $localQueueNumbers->contains($queue['number']);
                        });

                        if ($additionalQueues->isNotEmpty()) {
                            // Convert array to object untuk compatibility
                            $additionalQueues = $additionalQueues->map(function ($q) {
                                return (object) $q;
                            });
                            // Merge dengan queues yang ada
                            $loket->queues = $loket->queues->merge($additionalQueues);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Failed to fetch production queues for waiting room: '.$e->getMessage());
            }
        }

        foreach ($lokets as $loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'served')->first();
        }

        return view('antrian.ruang-tunggu.index', compact('lokets'));
    }
}
