<?php

// Script sederhana untuk test route get-klasifikasi
require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Models\Klasifikasi;

// Test ambil data klasifikasi langsung
$id = 1; // Ganti dengan ID yang ada di database
$klasifikasi = Klasifikasi::select('retensi_aktif', 'retensi_inaktif', 'retensi_keterangan', 'klasifikasi_keamanan')
    ->where('id_klasifikasi', $id)
    ->first();

if ($klasifikasi) {
    echo "Data klasifikasi ID $id ditemukan:\n";
    echo "Retensi Aktif: " . $klasifikasi->retensi_aktif . "\n";
    echo "Retensi Inaktif: " . $klasifikasi->retensi_inaktif . "\n";
    echo "Retensi Keterangan: " . $klasifikasi->retensi_keterangan . "\n";
    echo "Klasifikasi Keamanan: " . $klasifikasi->klasifikasi_keamanan . "\n";
    
    // Test JSON response
    echo "\nJSON Response:\n";
    echo json_encode($klasifikasi->toArray(), JSON_PRETTY_PRINT);
} else {
    echo "Data klasifikasi ID $id tidak ditemukan!\n";
}
