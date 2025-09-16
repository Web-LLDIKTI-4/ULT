<?php

namespace Database\Seeders;

use App\Models\Permissions;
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
        $permPJKegiatan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Penanggung Jawab Kegiatan', 'group_name' => 'manage-penanggung-jawab-kegiatan'], []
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
        $permLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Layanan', 'group_name' => 'manage-layanan'], []
        );
        $permULT = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen ULT', 'group_name' => 'manage-ult'], []
        );
        $permHalamanSuperadmin = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Superadmin', 'group_name' => 'superadmin'], []
        );
        $permHalamanKabag = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Kabag', 'group_name' => 'kabag'], []
        );
        $permHalamanOperator = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Operator Layanan', 'group_name' => 'operator-layanan'], []
        );
        $permHalamanOperatorULT = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Operator ULT', 'group_name' => 'operator-ult'], []
        );
        $permAntrian = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Antrian', 'group_name' => 'manage-antrian'], []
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
            $permHalamanSuperadmin->id, 
            $permSettings->id, 
            $permUsers->id, 
            $permPermissions->id, 
            $permRoles->id, 
            $permKlasifikasiLayanan->id,
            $permKategoriPelapor->id, 
            $permStatusLayanan->id, 
            $permTimKerja->id,
            $permPJKegiatan->id,
            $permPanduan->id
        ]);

        // ID 2
        $roleSekretaris = Role::firstOrCreate(['jenis_role' => 'SEKRETARIS'], []);
        $roleSekretaris->permissions()->syncWithoutDetaching([
            $permHalamanSekretaris->id, $permPengajuan->id, $permJadwalKegiatan->id
        ]);

        // ID 3
        $roleOperator = Role::firstOrCreate(['jenis_role' => 'OPERATOR LAYANAN'], []);
        $roleOperator->permissions()->syncWithoutDetaching([
            $permHalamanOperator->id, $permLayanan->id
        ]);

        // ID 4
        $roleOperator = Role::firstOrCreate(['jenis_role' => 'OPERATOR ULT'], []);
        $roleOperator->permissions()->syncWithoutDetaching([
            $permHalamanOperatorULT->id, $permULT->id, $permAntrian->id
        ]);

        // ID 5
        $roleKabag = Role::firstOrCreate(['jenis_role' => 'KEPALA BAGIAN'], []);
        $roleKabag->permissions()->syncWithoutDetaching([
            $permHalamanKabag->id, $permULT->id, $permLayanan->id
        ]);

        // ID 6
        $rolePengusul = Role::firstOrCreate(['jenis_role' => 'PENGUSUL'], []);
        $rolePengusul->permissions()->syncWithoutDetaching([$permHalamanPengusul->id]);

        $user = User::firstOrCreate(
            ['email' => 'superadmin@mail.com'],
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
                'instansi' => 'Nama Instansi',
                'theme_color' => '#1570e8'
            ]
        );

        // Jenis Pelayanan
        \App\Models\JenisPelayanan::firstOrCreate(['nama_jenis_pelayanan' => 'Instagram']);
        \App\Models\JenisPelayanan::firstOrCreate(['nama_jenis_pelayanan' => 'Whatsapp']);
        \App\Models\JenisPelayanan::firstOrCreate(['nama_jenis_pelayanan' => 'Email']);
        \App\Models\JenisPelayanan::firstOrCreate(['nama_jenis_pelayanan' => 'Lapor']);

        // Kategori Pelapor
        \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => 'Umum']);
        \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => 'Mahasiswa']);
        \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => 'Dosen']);
        \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => 'Yayasan']);
        \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => 'Lembaga']);

        // Klasifikasi Layanan
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Konsultasi']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Konflik Jabatan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Perundungan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Pengaduan Pelayanan Publik']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Gratifikasi']);

        // Status Layanan
        \App\Models\StatusLayanan::firstOrCreate(['nama_status' => 'Sudah Ditindaklanjut']);
        \App\Models\StatusLayanan::firstOrCreate(['nama_status' => 'Belum Ditindaklanjut']);
        \App\Models\StatusLayanan::firstOrCreate(['nama_status' => '-']);

        // Tim Kerja
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'PPM']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'DIPP']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'HKT']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'KLSP']);
        \App\Models\TimKerja::firstOrCreate(['nama_tim' => '-']);

        // Penanggung Jawab Kegiatan
        \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Staff']);
        \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Operator']);

        echo "Seeding Data Berhasil...! \n";
    }
}
