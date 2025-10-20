<?php
// File test sederhana
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'message' => 'Test file uploaded successfully!',
    'file' => __FILE__,
    'directory' => __DIR__,
    'time' => date('Y-m-d H:i:s')
]);
