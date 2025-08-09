<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DasarHukumSeederRektorat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update dasar hukum untuk perguruan tinggi
        // Hapus constraint sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('dasar_hukum')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $dasarHukum = [
            [
                'id_dasar_hukum' => 1,
                'nama_dasar_hukum' => 'UU No. 12 Tahun 2012 tentang Pendidikan Tinggi',
                'dokumen_dasar_hukum' => 'uu_12_2012_pendidikan_tinggi.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_dasar_hukum' => 2,
                'nama_dasar_hukum' => 'PP No. 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi',
                'dokumen_dasar_hukum' => 'pp_4_2014_penyelenggaraan_pt.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($dasarHukum as $item) {
            DB::table('dasar_hukum')->insert($item);
        }

        echo "✅ Dasar hukum perguruan tinggi berhasil dibuat!\n";
    }
}
