<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriTamuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori Tamu
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Umum']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Mahasiswa']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Dosen']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Yayasan']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Lembaga']);
    }
}
