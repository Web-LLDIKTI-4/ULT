<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Jenis Layanan
        \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Pengaduan Pelayanan Publik']);
        \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Konsultasi']);
    }
}
