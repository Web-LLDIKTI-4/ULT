<?php

namespace Database\Seeders;

use App\Models\Settings;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Settings::firstOrCreate(
            ['settingsid' => 1],
            [
                'app_name' => 'Sistem Penerima Layanan Tamu',
                'app_name_singkatan' => 'SPLT',
                'instansi' => 'Lembaga Layanan Pendidikan Tinggi Wilayah IV',
                'instansi_singkatan' => 'LLDIKTI WILAYAH IV',
                'theme_color' => '#1570e8',
                'link_tiktok' => 'https://www.tiktok.com/@lldiktiwilayah4',
                'link_x' => 'https://x.com/lldiktiwilayah4?s=09',
                'link_instagram' => 'https://www.instagram.com/lldiktiwilayah4?utm_medium=copy_link',
                'link_facebook' => 'https://www.facebook.com/lldiktiwilayah4/?tsid=0.24115179413463506&source=result',
                'link_youtube' => 'https://www.youtube.com/c/LLDIKTIWILAYAH4',
            ]
        );
    }
}
