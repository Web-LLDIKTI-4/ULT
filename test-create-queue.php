<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "============================================\n";
echo "  Test Create Queue & Sync to Production\n";
echo "============================================\n\n";

$api = new \App\Services\ProductionApiClient();

echo "[1] Check Production API Status...\n";
if ($api->isEnabled()) {
    echo "   ✅ Production API is enabled\n";
    echo "   URL: " . env('PRODUCTION_API_URL') . "\n\n";
} else {
    echo "   ❌ Production API is disabled\n\n";
}

echo "[2] Get last queue number from local...\n";
$lastLocal = \App\Models\Queue::whereDate('created_at', now()->format('Y-m-d'))
    ->orderByDesc('created_at')
    ->first();
$lastNumberLocal = $lastLocal ? (int) substr($lastLocal->number, 3) : 0;
echo "   Last local: " . ($lastLocal ? $lastLocal->number : 'none') . " (number: $lastNumberLocal)\n\n";

echo "[3] Get last queue number from production...\n";
$lastNumberProduction = 0;
if ($api->isEnabled()) {
    $lastQueueNumberProduction = $api->getLastQueueNumber('ULT');
    if ($lastQueueNumberProduction) {
        $lastNumberProduction = (int) substr($lastQueueNumberProduction, 3);
    }
    echo "   Last production: " . ($lastQueueNumberProduction ?: 'none') . " (number: $lastNumberProduction)\n\n";
} else {
    echo "   Skipped (API disabled)\n\n";
}

echo "[4] Determine next queue number...\n";
$lastNumber = max($lastNumberLocal, $lastNumberProduction);
$nextNumber = 'ULT' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
echo "   Next number: $nextNumber\n\n";

echo "[5] Creating new queue in LOCAL database...\n";
$queue = \App\Models\Queue::create([
    'number' => $nextNumber,
    'status' => 'waiting',
]);
echo "   ✅ Queue created (ID: {$queue->id})\n";
echo "   Number: {$queue->number}\n";
echo "   Status: {$queue->status}\n";
echo "   Time: {$queue->created_at}\n\n";

echo "[6] Wait 2 seconds for sync to complete...\n";
sleep(2);
echo "   Done\n\n";

echo "[7] Verify sync to PRODUCTION...\n";
if ($api->isEnabled()) {
    $productionQueues = $api->getQueues(date('Y-m-d'));
    
    // Cari queue dengan number yang sama
    $synced = false;
    foreach ($productionQueues as $pQueue) {
        if ($pQueue['number'] === $queue->number) {
            $synced = true;
            echo "   ✅ FOUND in production!\n";
            echo "   Number: {$pQueue['number']}\n";
            echo "   Status: {$pQueue['status']}\n";
            echo "   Created: {$pQueue['created_at']}\n";
            break;
        }
    }
    
    if (!$synced) {
        echo "   ⚠️  NOT FOUND in production!\n";
        echo "   Total queues in production today: " . count($productionQueues) . "\n";
        echo "\n   Checking sync manually...\n";
        
        // Try manual sync
        $result = $api->syncQueue([
            'number' => $queue->number,
            'counter_id' => $queue->counterid,
            'jenis_layanan_id' => null,
            'status' => $queue->status,
            'called_at' => $queue->called_at,
            'finished_at' => $queue->finished_at,
            'created_at' => $queue->created_at,
            'updated_at' => $queue->updated_at,
        ]);
        
        if ($result) {
            echo "   ✅ Manual sync successful!\n";
        } else {
            echo "   ❌ Manual sync failed!\n";
            echo "   Check storage/logs/laravel.log for details\n";
        }
    }
} else {
    echo "   Skipped (API disabled)\n";
}

echo "\n============================================\n";
echo "  Test Complete!\n";
echo "============================================\n\n";

echo "Summary:\n";
echo "  Local Queue: {$queue->number} (ID: {$queue->id})\n";
echo "  Production Sync: " . ($synced ? "✅ SUCCESS" : "⚠️  CHECK LOGS") . "\n\n";

echo "Next: Try print struk via web interface\n";
echo "  URL: http://127.0.0.1:8000/antrian/print\n\n";
