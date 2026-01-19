<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusTindaklanjutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // Status Tindak Lanjut
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Sudah Ditindaklanjut']);
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Belum Ditindaklanjut']);
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => '-']);
    }
}
