<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenanggungJawabKegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Penanggung Jawab Kegiatan
        \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Staff']);
        \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Operator']);
    }
}
