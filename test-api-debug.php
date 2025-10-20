<?php

echo "============================================\n";
echo "  Testing Production API\n";
echo "============================================\n\n";

$apiUrl = 'https://ult.lldikti4.id/mysql-proxy.php';
$apiToken = 'sdflksdjfhsdfhsfhiewhwiuf37289728hfbn';

echo "[1] Testing URL accessibility...\n";
echo "URL: $apiUrl\n\n";

// Test 1: Simple GET request
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "Error: $error\n";
}
echo "Response: " . substr($response, 0, 200) . "\n\n";

if ($httpCode == 404) {
    echo "❌ ERROR 404 - File tidak ditemukan!\n\n";
    echo "Kemungkinan penyebab:\n";
    echo "1. File belum terupload\n";
    echo "2. Path salah (bukan di /api/mysql-proxy.php)\n";
    echo "3. Nama file salah (bukan mysql-proxy.php)\n";
    echo "4. URL domain salah\n\n";
    
    echo "Coba test URL alternatif:\n";
    
    // Test alternatif URLs
    $alternatives = [
        'https://ult.lldikti4.id/mysql-proxy.php',
        'https://www.ult.lldikti4.id/api/mysql-proxy.php',
        'http://ult.lldikti4.id/api/mysql-proxy.php',
    ];
    
    foreach ($alternatives as $altUrl) {
        echo "\nTesting: $altUrl\n";
        $ch = curl_init($altUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        echo "  → HTTP $code " . ($code == 200 || $code == 401 ? "✅ FOUND!" : "❌");
        echo "\n";
    }
    
    exit(1);
}

echo "\n[2] Testing with API token...\n";

// Test 2: POST with token
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiToken
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['action' => 'test']));
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "Error: $error\n";
}
echo "Response:\n";
echo $response . "\n\n";

$data = json_decode($response, true);

if (isset($data['success']) && $data['success']) {
    echo "✅ SUCCESS! Connection to production database works!\n";
    echo "\nDatabase: " . ($data['database'] ?? 'N/A') . "\n";
    echo "Message: " . ($data['message'] ?? 'N/A') . "\n";
} else {
    echo "❌ FAILED!\n";
    if (isset($data['error'])) {
        echo "Error: " . $data['error'] . "\n";
    }
}

echo "\n============================================\n";
