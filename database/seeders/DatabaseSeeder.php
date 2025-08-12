<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Settings;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        echo "Persiapan Seeding Data ke Database Sistem Penerima Layanan Tamu... \n";
        
        Role::create([
            'jenis_role' => 'SUPERADMIN'
        ]);
        Role::create([
            'jenis_role' => 'PENGGUNA'
        ]);

        $roleid = Role::where('jenis_role', 'SUPERADMIN')->first()->id;

        User::create([
            'roleid' => $roleid,
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('123'),
        ]);

        Settings::create([
            'settingsid' => Str::random(12),
            'app_name' => 'Sistem Penerima Layanan Tamu',
            'theme_color' => '#007bff', // Warna ungu
            'logo_small' => 'logo.png',
            'logo_large' => 'logo-landscape.png',
            'background_image' => 'bg-image.jpg',
        ]);

        echo "Seeding Data Berhasil...! \n";
    }
}
