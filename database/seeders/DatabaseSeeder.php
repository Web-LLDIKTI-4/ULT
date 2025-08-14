<?php

namespace Database\Seeders;

use App\Models\Permissions;
use App\Models\Role;
use App\Models\RolePermissions;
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

        $permSettings = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Settings', 'group_name' => 'manage-settings'], []
        );
        $permUsers = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Users', 'group_name' => 'manage-users'], []
        );
        $permPermissions = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Permissions', 'group_name' => 'manage-permissions'], []
        );
        $permRoles = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Roles', 'group_name' => 'manage-roles'], []
        );
        $permHalamanSekretaris = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Sekretaris', 'group_name' => 'sekretaris-pimpinan'], []
        );
        $permHalamanPengusul = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Pengusul', 'group_name' => 'pengusul'], []
        );

        $roleSuperadmin = Role::firstOrCreate(['jenis_role' => 'SUPERADMIN'], []);
        $roleSuperadmin->permissions()->syncWithoutDetaching([
            $permSettings->id, $permUsers->id, $permPermissions->id, $permRoles->id
        ]);

        $roleSekretaris = Role::firstOrCreate(['jenis_role' => 'SEKRETARIS PIMPINAN'], []);
        $roleSekretaris->permissions()->syncWithoutDetaching([$permHalamanSekretaris->id]);

        $rolePengusul = Role::firstOrCreate(['jenis_role' => 'PENGUSUL'], []);
        $rolePengusul->permissions()->syncWithoutDetaching([$permHalamanPengusul->id]);

        $user = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'roleid' => $roleSuperadmin->id,
                'name' => 'Super Admin',
                'phone' => '6281234567890',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        Settings::firstOrCreate(
            ['settingsid' => 1],
            [
                'app_name' => 'Sistem Penerima Layanan Tamu',
                'theme_color' => '#007bff'
            ]
        );

        echo "Seeding Data Berhasil...! \n";
    }
}
