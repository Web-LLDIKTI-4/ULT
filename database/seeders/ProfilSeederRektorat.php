<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfilSeederRektorat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profil')->updateOrInsert(['id_profil' => 1], [
            'id_profil' => 1,
            'nama_aplikasi' => 'SIAD Nama PT - Arsip',
            'kepanjangan_aplikasi' => 'Sistem Informasi Administrasi Digital Nama PT - Arsip',
            'nama_copyright' => 'Nama Perguruan Tinggi',
            'logo_instansi' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo "✅ Profil aplikasi rektorat berhasil diupdate!\n";
    }
}
