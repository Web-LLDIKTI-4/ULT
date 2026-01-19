<?php

namespace Database\Seeders;

use App\Models\Permissions;
use App\Models\Role;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        echo "Persiapan Seeding Data ke Database Sistem Penerima Layanan Tamu... \n";
        
        $this->call([
            // SettingSeeder::class,
            PermissionsSeeder::class,
            // RoleSeeder::class,
            // UserSeeder::class,
            // StatusTindaklanjutSeeder::class,
            // StatusPengaduanSeeder::class,
            // KategoriInformasiSeeder::class,
            // KategoriTamuSeeder::class,
            // PlatformPengaduanSeeder::class,
            // KlasifikasiLayananSeeder::class,
            // JenisLayananSeeder::class,
            // PICTimKerjaSeeder::class,
            // PenanggungJawabKegiatanSeeder::class,
        ]);
        
        echo "Seeding Data Berhasil...! \n";
    }
}
