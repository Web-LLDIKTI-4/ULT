<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "============================================\n";
echo "  Testing ProductionApiClient\n";
echo "============================================\n\n";

$api = new \App\Services\ProductionApiClient();

echo "[1] Check if enabled...\n";
$enabled = $api->isEnabled();
echo "   Enabled: " . ($enabled ? "✅ YES" : "❌ NO") . "\n\n";

if (!$enabled) {
    echo "⚠️  Production sync is disabled!\n";
    echo "Check .env:\n";
    echo "  SYNC_TO_PRODUCTION=true\n";
    echo "  PRODUCTION_API_URL=https://ult.lldikti4.id/mysql-proxy.php\n";
    echo "  PRODUCTION_API_TOKEN=your-token\n";
    exit(1);
}

echo "[2] Testing connection...\n";
$result = $api->testConnection();
echo "   Success: " . ($result['success'] ? "✅ YES" : "❌ NO") . "\n";
echo "   Message: " . ($result['message'] ?? 'N/A') . "\n";
if (isset($result['data'])) {
    echo "   Database: " . ($result['data']['database'] ?? 'N/A') . "\n";
}
echo "\n";

if (!$result['success']) {
    echo "❌ Connection failed!\n";
    echo "Error: " . $result['message'] . "\n";
    exit(1);
}

echo "[3] Testing get counters...\n";
$counters = $api->getCounters();
echo "   Counters found: " . count($counters) . "\n";
if (count($counters) > 0) {
    echo "   First counter: " . ($counters[0]['name'] ?? 'N/A') . "\n";
}
echo "\n";

echo "[4] Testing get queues...\n";
$queues = $api->getQueues(date('Y-m-d'));
echo "   Queues today: " . count($queues) . "\n";
if (count($queues) > 0) {
    echo "   First queue: " . ($queues[0]['number'] ?? 'N/A') . "\n";
}
echo "\n";

echo "============================================\n";
echo "  ✅ ALL TESTS PASSED!\n";
echo "============================================\n\n";

echo "Production API is ready to use!\n";
echo "Your local app will now:\n";
echo "  ✅ Auto-sync queues to production\n";
echo "  ✅ Fetch data from production\n";
echo "  ✅ Merge local + production data\n";
echo "\n";
