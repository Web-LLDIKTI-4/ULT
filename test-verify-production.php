<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ProductionApiClient;

$api = new ProductionApiClient();

echo "=== VERIFYING PRODUCTION DATABASE ===\n\n";

// Test 1: Get all queues (tidak filter by date)
echo "1. Getting ALL queues from production (no date filter)...\n";
try {
    $response = Illuminate\Support\Facades\Http::timeout(30)
        ->withHeaders([
            'Authorization' => 'Bearer sdflksdjfhsdfhsfhiewhwiuf37289728hfbn',
            'Accept' => 'application/json',
        ])
        ->post('https://ult.lldikti4.id/mysql-proxy.php', [
            'action' => 'query',
            'sql' => 'SELECT * FROM queues ORDER BY id DESC LIMIT 10',
            'params' => []
        ]);

    if ($response->successful()) {
        $result = $response->json();
        echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    } else {
        echo "❌ Failed: " . $response->status() . " - " . $response->body() . "\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n\n";
}

// Test 2: Count total queues
echo "2. Counting total queues...\n";
try {
    $response = Illuminate\Support\Facades\Http::timeout(30)
        ->withHeaders([
            'Authorization' => 'Bearer sdflksdjfhsdfhsfhiewhwiuf37289728hfbn',
            'Accept' => 'application/json',
        ])
        ->post('https://ult.lldikti4.id/mysql-proxy.php', [
            'action' => 'query',
            'sql' => 'SELECT COUNT(*) as total FROM queues',
            'params' => []
        ]);

    if ($response->successful()) {
        $result = $response->json();
        echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    } else {
        echo "❌ Failed: " . $response->status() . " - " . $response->body() . "\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n\n";
}

// Test 3: Check for TEST999 specifically
echo "3. Looking for number=TEST999...\n";
try {
    $response = Illuminate\Support\Facades\Http::timeout(30)
        ->withHeaders([
            'Authorization' => 'Bearer sdflksdjfhsdfhsfhiewhwiuf37289728hfbn',
            'Accept' => 'application/json',
        ])
        ->post('https://ult.lldikti4.id/mysql-proxy.php', [
            'action' => 'query',
            'sql' => 'SELECT * FROM queues WHERE number = ?',
            'params' => ['TEST999']
        ]);

    if ($response->successful()) {
        $result = $response->json();
        echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    } else {
        echo "❌ Failed: " . $response->status() . " - " . $response->body() . "\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n\n";
}

echo "=== VERIFICATION COMPLETE ===\n";
