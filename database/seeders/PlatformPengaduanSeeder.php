<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlatformPengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Jenis Pelayanan
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Instagram']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Whatsapp']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Email']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Lapor']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => '4Empat']);
    }
}
