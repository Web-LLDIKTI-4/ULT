<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusPengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Status Pengaduan
        \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Dibuka']);
        \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Ditutup']);
    }
}
