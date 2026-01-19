<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PICTimKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tim Kerja
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'PPM']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'DIPP']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'HKT']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'KLSP']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => '-']);
    }
}
