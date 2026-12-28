<?php

namespace Database\Seeders;

use App\Models\Permissions;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['permission_name' => 'Manajemen Settings', 'group_name' => 'manage-settings'],
            ['permission_name' => 'Manajemen Users', 'group_name' => 'manage-users'],
            ['permission_name' => 'Manajemen Panduan', 'group_name' => 'manage-panduan'],
            ['permission_name' => 'Manajemen Jadwal Kegiatan', 'group_name' => 'manage-jadwal-kegiatan'],
            ['permission_name' => 'Manajemen Penanggung Jawab Kegiatan', 'group_name' => 'manage-penanggung-jawab-kegiatan'],
            ['permission_name' => 'Lihat Permissions', 'group_name' => 'view-permissions'],
            ['permission_name' => 'Manajemen Roles', 'group_name' => 'manage-roles'],
            ['permission_name' => 'Manajemen Kategori Tamu', 'group_name' => 'manage-kategori-tamu'],
            ['permission_name' => 'Manajemen Platform Pengaduan', 'group_name' => 'manage-platform-pengaduan'],
            ['permission_name' => 'Manajemen Klasifikasi Layanan', 'group_name' => 'manage-klasifikasi-layanan'],
            ['permission_name' => 'Manajemen Jenis Layanan', 'group_name' => 'manage-jenis-layanan'],
            ['permission_name' => 'Manajemen Status Tindak Lanjut', 'group_name' => 'manage-status-tindaklanjut'],
            ['permission_name' => 'Manajemen Status Pengaduan', 'group_name' => 'manage-status-pengaduan'],
            ['permission_name' => 'Manajemen Tim Kerja', 'group_name' => 'manage-tim-kerja'],
            ['permission_name' => 'Manajemen Pengajuan', 'group_name' => 'manage-pengajuan'],
            ['permission_name' => 'Manajemen Layanan Informasi', 'group_name' => 'manage-pengaduan'],
            ['permission_name' => 'Manajemen ULT', 'group_name' => 'manage-ult'],
            ['permission_name' => 'Halaman Antrian', 'group_name' => 'manage-antrian'],
            ['permission_name' => 'Halaman Pengusul', 'group_name' => 'pengusul'],
            ['permission_name' => 'Manajemen Buku Register Pelayanan Informasi Publik', 'group_name' => 'manage-buku-register-pelayanan-informasi-publik'],
            ['permission_name' => 'Manajemen Rekapitulasi Audiensi', 'group_name' => 'manage-rekapitulasi-audiensi'],
            ['permission_name' => 'Manajemen Jadwal Kegiatan Pimpinan', 'group_name' => 'manage-jadwal-kegiatan-pimpinan'],
            ['permission_name' => 'Manajemen Kategori Informasi', 'group_name' => 'manage-kategori-informasi'],
            ['permission_name' => 'Manajemen Penerimaan Berkas ULT', 'group_name' => 'manage-penerimaan-berkas-ult'],
            ['permission_name' => 'Manajemen Penerimaan Berkas Non ULT', 'group_name' => 'manage-penerimaan-berkas-non-ult'],
            ['permission_name' => 'Manajemen Nama Penerima Berkas', 'group_name' => 'manage-nama-penerima-berkas'],
            ['permission_name' => 'Manajemen Tujuan Penerima Berkas', 'group_name' => 'manage-tujuan-penerima-berkas'],
            ['permission_name' => 'Manajemen History Hapus Layanan', 'group_name' => 'manage-history-hapus-layanan'],
            ['permission_name' => 'Manajemen Log Pengguna', 'group_name' => 'manage-log-pengguna'],
            ['permission_name' => 'Manajemen Notulensi Rapat', 'group_name' => 'manage-notulensi-rapat'],
            ['permission_name' => 'Manajemen Perguruan Tinggi', 'group_name' => 'manage-perguruan-tinggi'],
            ['permission_name' => 'Manajemen Kontak Pimpinan PT', 'group_name' => 'manage-kontak-pimpinan-pt'],
            ['permission_name' => 'Manajemen FAQ', 'group_name' => 'manage-faq'],
            ['permission_name' => 'Manajemen Standar Pelayanan Publik', 'group_name' => 'manage-standar-pelayanan'],
        ];

        foreach ($permissions as $permission) {
            Permissions::firstOrCreate($permission);
        }
    }
}
