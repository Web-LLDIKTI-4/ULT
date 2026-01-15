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
                        $localQueueNumbers = $loket->queues->pluck('number')->toArray();
                        
                        $additionalQueues = collect($productionQueues)->filter(function ($queue) use ($localQueueNumbers, $loket) {
                            return $queue['counterid'] == $loket->id && !in_array($queue['number'], $localQueueNumbers);
                        });

                        if ($additionalQueues->isNotEmpty()) {
                            // Convert array to Queue model instances untuk compatibility
                            $additionalQueues = $additionalQueues->map(function ($q) {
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
                                return $queueModel;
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

    public function getData()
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
                        $localQueueNumbers = $loket->queues->pluck('number')->toArray();
                        
                        $additionalQueues = collect($productionQueues)->filter(function ($queue) use ($localQueueNumbers, $loket) {
                            return $queue['counterid'] == $loket->id && !in_array($queue['number'], $localQueueNumbers);
                        });

                        if ($additionalQueues->isNotEmpty()) {
                            // Convert array to Queue model instances untuk compatibility
                            $additionalQueues = $additionalQueues->map(function ($q) {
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
                                return $queueModel;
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

        return response()->json([
            'lokets' => $lokets->map(function ($loket) {
                return [
                    'id' => $loket->id,
                    'name' => $loket->name,
                    'is_active' => $loket->is_active,
                    'waitingQueue' => $loket->waitingQueue ? [
                        'id' => $loket->waitingQueue->id,
                        'number' => $loket->waitingQueue->number,
                        'status' => $loket->waitingQueue->status,
                    ] : null,
                    'servingQueue' => $loket->servingQueue ? [
                        'id' => $loket->servingQueue->id,
                        'number' => $loket->servingQueue->number,
                        'status' => $loket->servingQueue->status,
                    ] : null,
                ];
            })
        ]);
    }
}
