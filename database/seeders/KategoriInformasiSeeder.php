<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriInformasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori Informasi
        \App\Models\KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => 'Data Dosen']);
        \App\Models\KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => 'Data Mahasiswa']);
        \App\Models\KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => 'Data Pegawai']);
        \App\Models\KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => 'Data Keuangan']);
        \App\Models\KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => 'Data Sarana dan Prasarana']);
    }
}
