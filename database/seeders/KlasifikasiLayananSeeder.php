<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KlasifikasiLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Klasifikasi Layanan
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Konflik Jabatan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Perundungan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Gratifikasi']);
    }
}
