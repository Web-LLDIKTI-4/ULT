<?php

namespace Database\Seeders;

use App\Models\Permissions;
use App\Models\JadwalKegiatan;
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
        $permPanduan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Panduan', 'group_name' => 'manage-panduan'], []
        );
        $permJadwalKegiatan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Jadwal Kegiatan', 'group_name' => 'manage-jadwal-kegiatan'], []
        );
        $permPermissions = Permissions::firstOrCreate(
            ['permission_name' => 'Lihat Permissions', 'group_name' => 'view-permissions'], []
        );
        $permRoles = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Roles', 'group_name' => 'manage-roles'], []
        );
        $permKategoriPelapor = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Kategori Pelapor', 'group_name' => 'manage-kategori-pelapor'], []
        );
        $permKlasifikasiLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Klasifikasi Layanan', 'group_name' => 'manage-klasifikasi-layanan'], []
        );
        $permStatusLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Status Layanan', 'group_name' => 'manage-status-layanan'], []
        );
        $permTimKerja = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Tim Kerja', 'group_name' => 'manage-tim-kerja'], []
        );
        $permPengajuan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Pengajuan', 'group_name' => 'manage-pengajuan'], []
        );
        $permPengaduan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Pengaduan', 'group_name' => 'manage-pengaduan'], []
        );
        $permHalamanSuperadmin = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Superadmin', 'group_name' => 'superadmin'], []
        );
        $permHalamanOperator = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Operator', 'group_name' => 'operator'], []
        );
        $permHalamanSekretaris = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Sekretaris', 'group_name' => 'sekretaris-pimpinan'], []
        );
        $permHalamanPengusul = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Pengusul', 'group_name' => 'pengusul'], []
        );

        // Role dibawah adalah important
        // ID 1
        $roleSuperadmin = Role::firstOrCreate(['jenis_role' => 'SUPERADMIN'], []);
        $roleSuperadmin->permissions()->syncWithoutDetaching([
            $permHalamanSuperadmin->id, $permSettings->id, $permUsers->id, $permPermissions->id, $permRoles->id, $permJadwalKegiatan->id
        ]);

        // ID 2
        $roleSekretaris = Role::firstOrCreate(['jenis_role' => 'SEKRETARIS'], []);
        $roleSekretaris->permissions()->syncWithoutDetaching([$permHalamanSekretaris->id, $permPengajuan->id]);

        // ID 3
        $roleOperator = Role::firstOrCreate(['jenis_role' => 'OPERATOR PENGADUAN'], []);
        $roleOperator->permissions()->syncWithoutDetaching([$permHalamanOperator->id, $permPengaduan->id]);

        // ID 4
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
                'instansi' => 'Dinas Komunikasi dan Informatika',
                'theme_color' => '#007bff'
            ]
        );

        JadwalKegiatan::create(
            [
                'userid' => $user->id,
                'mulai_waktu_kegiatan' => now(),
                'selesai_waktu_kegiatan' => now()->addHours(1),
                'nama_kegiatan' => 'Kegiatan Pertama',
                'bersangkutan' => 'Jhon Doe'
            ]
        );

        JadwalKegiatan::create(
            [
                'userid' => $user->id,
                'mulai_waktu_kegiatan' => now(),
                'selesai_waktu_kegiatan' => now()->addHours(5),
                'nama_kegiatan' => 'Kegiatan Kedua',
                'bersangkutan' => 'All Staf'
            ]
        );

        echo "Seeding Data Berhasil...! \n";
    }
}
