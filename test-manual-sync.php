<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing manual sync...\n\n";

$api = new \App\Services\ProductionApiClient();

$testData = [
    'number' => 'TEST999',
    'counterid' => null,
    'jenislayananid' => null,
    'status' => 'waiting',
    'called_at' => null,
    'finished_at' => null,
];

echo "Data to sync:\n";
print_r($testData);
echo "\n";

echo "Attempting sync...\n";
try {
    $result = $api->syncQueue($testData);
    echo "Result: " . ($result ? "✅ SUCCESS" : "❌ FAILED") . "\n";
    
    // Check log untuk error detail
    $log = file_get_contents('storage/logs/laravel.log');
    $lines = explode("\n", $log);
    $lastLines = array_slice($lines, -5);
    
    echo "\nLast log entries:\n";
    foreach ($lastLines as $line) {
        if (!empty(trim($line))) {
            echo $line . "\n";
        }
    }
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nChecking in production...\n";
$queues = $api->getQueues(date('Y-m-d'));
echo "Total queues in production: " . count($queues) . "\n";

foreach ($queues as $q) {
    if ($q['number'] === 'TEST999') {
        echo "✅ Found TEST999 in production!\n";
        print_r($q);
    }
}
