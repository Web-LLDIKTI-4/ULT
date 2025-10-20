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
        $permKategoriTamu = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Kategori Tamu', 'group_name' => 'manage-kategori-tamu'], []
        );
        $permPlatformPengaduan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Platform Pengaduan', 'group_name' => 'manage-platform-pengaduan'], []
        );
        $permKlasifikasiLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Klasifikasi Layanan', 'group_name' => 'manage-klasifikasi-layanan'], []
        );
        $permJenisLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Jenis Layanan', 'group_name' => 'manage-jenis-layanan'], []
        );
        $permStatusTindaklanjut = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Status Tindak Lanjut', 'group_name' => 'manage-status-tindaklanjut'], []
        );
        $permStatusPengaduan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Status Pengaduan', 'group_name' => 'manage-status-pengaduan'], []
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
        $permULT = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen ULT', 'group_name' => 'manage-ult'], []
        );
        $permHalamanSuperadmin = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Superadmin', 'group_name' => 'superadmin'], []
        );
        $permHalamanKabag = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Kabag', 'group_name' => 'kabag'], []
        );
        $permHalamanOperatorPengaduan = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Pengaduan', 'group_name' => 'operator-pengaduan'], []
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
        $permBukuRegisterPelayananInformasiPublik = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Buku Register Pelayanan Informasi Publik', 'group_name' => 'manage-buku-register-pelayanan-informasi-publik'], []
        );
        $permRekapitulasiAudiensi = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Rekapitulasi Audiensi', 'group_name' => 'manage-rekapitulasi-audiensi'], []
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
            $permJenisLayanan->id,
            $permKategoriTamu->id,
            $permPlatformPengaduan->id,
            $permStatusTindaklanjut->id,
            $permStatusPengaduan->id,
            $permTimKerja->id,
            $permPJKegiatan->id,
            $permPanduan->id,
            $permPengaduan->id,
            $permPengajuan->id,
            $permULT->id,
            $permAntrian->id,
            $permJadwalKegiatan->id,
        ]);

        // ID 2
        $roleSekretaris = Role::firstOrCreate(['jenis_role' => 'SEKRETARIS'], []);
        $roleSekretaris->permissions()->syncWithoutDetaching([
            $permRekapitulasiAudiensi->id, $permJadwalKegiatan->id,
        ]);

        // ID 3
        $roleOperator = Role::firstOrCreate(['jenis_role' => 'OPERATOR PENGADUAN'], []);
        $roleOperator->permissions()->syncWithoutDetaching([
            $permHalamanOperatorPengaduan->id, $permPengaduan->id,
        ]);

        // ID 4
        $roleOperatorULT = Role::firstOrCreate(['jenis_role' => 'OPERATOR ULT'], []);
        $roleOperatorULT->permissions()->syncWithoutDetaching([
            $permHalamanOperatorULT->id, $permULT->id, $permAntrian->id,
        ]);

        // ID 5
        $roleKabag = Role::firstOrCreate(['jenis_role' => 'KEPALA BAGIAN'], []);
        $roleKabag->permissions()->syncWithoutDetaching([
            $permHalamanKabag->id, $permULT->id, $permPengaduan->id,
        ]);

        // ID 6
        $rolePengusul = Role::firstOrCreate(['jenis_role' => 'PENGUSUL'], []);
        $rolePengusul->permissions()->syncWithoutDetaching([$permHalamanPengusul->id]);

        // ID 7
        $roleAdminOperatorULT = Role::firstOrCreate(['jenis_role' => 'ADMIN PENGADUAN ULT'], []);
        $roleAdminOperatorULT->permissions()->syncWithoutDetaching([
            $permPengaduan->id, $permULT->id, $permBukuRegisterPelayananInformasiPublik->id,
        ]);

        // Superadmin
        $user = User::firstOrCreate(
            ['email' => 'superadmin@mail.com'],
            [
                'roleid' => $roleSuperadmin->id,
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'phone' => '6281234567890',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Kabag
        $user = User::firstOrCreate(
            ['email' => 'kabag@mail.com'],
            [
                'roleid' => $roleKabag->id,
                'name' => 'KABAG',
                'username' => 'kabag',
                'phone' => '6281234567891',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Admin Operator Pengaduan dan ULT
        $user = User::firstOrCreate(
            ['email' => 'adminpengaduanult@mail.com'],
            [
                'roleid' => $roleAdminOperatorULT->id,
                'name' => 'Admin Pengaduan dan ULT',
                'username' => 'adminpengaduanult',
                'phone' => '6281234567892',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Operator Pengaduan
        $user = User::firstOrCreate(
            ['email' => 'op@mail.com'],
            [
                'roleid' => $roleOperator->id,
                'name' => 'Operator Pengaduan',
                'username' => 'operatorpengaduan',
                'phone' => '6281234567893',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Operator ULT
        $user = User::firstOrCreate(
            ['email' => 'op.ult@mail.com'],
            [
                'roleid' => $roleOperatorULT->id,
                'name' => 'Operator ULT',
                'username' => 'operatorult',
                'phone' => '6281234567894',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Sekretaris
        $user = User::firstOrCreate(
            ['email' => 'sekretaris@mail.com'],
            [
                'roleid' => $roleSekretaris->id,
                'name' => 'Sekretaris',
                'username' => 'sekretaris',
                'phone' => '6281234567895',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        );

        // Pengusul
        $user = User::firstOrCreate(
            ['email' => 'apiprs24@gmail.com'],
            [
                'roleid' => $rolePengusul->id,
                'name' => 'Pengusul',
                'username' => 'pengusul',
                'phone' => '6281234567896',
                'password' => Hash::make('123'),
                'status_account' => 'active',
            ]
        );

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

        // Jenis Pelayanan
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Instagram']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Whatsapp']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Email']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Lapor']);
        \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => '4Empat']);

        // Kategori Tamu
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Umum']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Mahasiswa']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Dosen']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Yayasan']);
        \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Lembaga']);

        // Klasifikasi Layanan
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Konflik Jabatan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Perundungan']);
        \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Gratifikasi']);

        // Jenis Layanan
        \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Pengaduan Pelayanan Publik']);
        \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Konsultasi']);

        // Status Pengaduan
        \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Buka']);
        \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Tutup']);

        // Status Tindak Lanjut
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Sudah Ditindaklanjut']);
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Belum Ditindaklanjut']);
        \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => '-']);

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
