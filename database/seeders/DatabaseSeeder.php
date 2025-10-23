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
        $permJadwalKegiatanPimpinan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Jadwal Kegiatan Pimpinan', 'group_name' => 'manage-jadwal-kegiatan-pimpinan'], []
        );
        $permKategoriInformasi = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Kategori Informasi', 'group_name' => 'manage-kategori-informasi'], []
        );
        $updateStatusPenerimaanBerkas = Permissions::firstOrCreate(
            ['permission_name' => 'Update Status Penerimaan Berkas', 'group_name' => 'update-status-penerimaan-berkas-ult'], []
        );

        echo "Seeding Data Berhasil...! \n";
    }
}
