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
        $permAntrian = Permissions::firstOrCreate(
            ['permission_name' => 'Halaman Antrian', 'group_name' => 'manage-antrian'], []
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
        $PermPenerimaanBerkasULT = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Penerimaan Berkas ULT', 'group_name' => 'manage-penerimaan-berkas-ult'], []
        );
        $PermPenerimaanBerkasNonULT = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Penerimaan Berkas Non ULT', 'group_name' => 'manage-penerimaan-berkas-non-ult'], []
        );
        $permNamaPenerimaBerkas = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Nama Penerima Berkas', 'group_name' => 'manage-nama-penerima-berkas'], []
        );
        $permTujuanPenerimaBerkas = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen Tujuan Penerima Berkas', 'group_name' => 'manage-tujuan-penerima-berkas'], []
        );
        $permHistoryHapusLayanan = Permissions::firstOrCreate(
            ['permission_name' => 'Manajemen History Hapus Layanan', 'group_name' => 'manage-history-hapus-layanan'], []
        );

        // $roleSuperadmin = Role::firstOrCreate(['jenis_role' => 'SUPERADMIN'], []);
        // $roleSuperadmin->permissions()->syncWithoutDetaching([
        //     $permSettings->id,
        //     $permUsers->id,
        //     $permPermissions->id,
        //     $permRoles->id,
        //     $permKlasifikasiLayanan->id,
        //     $permJenisLayanan->id,
        //     $permKategoriTamu->id,
        //     $permPlatformPengaduan->id,
        //     $permStatusTindaklanjut->id,
        //     $permStatusPengaduan->id,
        //     $permTimKerja->id,
        //     $permPJKegiatan->id,
        //     $permPanduan->id,
        //     $permPengaduan->id,
        //     $permPengajuan->id,
        //     $permULT->id,
        //     $permAntrian->id,
        //     $permJadwalKegiatan->id,
        //     $permBukuRegisterPelayananInformasiPublik->id,
        //     $permRekapitulasiAudiensi->id,
        //     $permJadwalKegiatanPimpinan->id,
        //     $permKategoriInformasi->id,
        //     $updateStatusPenerimaanBerkas->id,
        // ]);

        // Create permission_accesses for superadmin with full access (CRUD)
        // $superadminPermissions = [
        //     $permSettings->id,
        //     $permUsers->id,
        //     $permPermissions->id,
        //     $permRoles->id,
        //     $permKlasifikasiLayanan->id,
        //     $permJenisLayanan->id,
        //     $permKategoriTamu->id,
        //     $permPlatformPengaduan->id,
        //     $permStatusTindaklanjut->id,
        //     $permStatusPengaduan->id,
        //     $permTimKerja->id,
        //     $permPJKegiatan->id,
        //     $permPanduan->id,
        //     $permPengaduan->id,
        //     $permPengajuan->id,
        //     $permULT->id,
        //     $permAntrian->id,
        //     $permJadwalKegiatan->id,
        //     $permBukuRegisterPelayananInformasiPublik->id,
        //     $permRekapitulasiAudiensi->id,
        //     $permJadwalKegiatanPimpinan->id,
        //     $permKategoriInformasi->id,
        // ];

        // foreach ($superadminPermissions as $permissionId) {
        //     \App\Models\PermissionAccess::updateOrCreate(
        //         [
        //             'roleid' => $roleSuperadmin->id,
        //             'permissionsid' => $permissionId,
        //         ],
        //         [
        //             'can_create' => true,
        //             'can_show' => true,
        //             'can_update' => true,
        //             'can_delete' => true,
        //             'can_update_status_penerimaan_berkas_ult' => false,
        //         ]
        //     );
        // }

        // // Special permission access for update status penerimaan berkas
        // \App\Models\PermissionAccess::updateOrCreate(
        //     [
        //         'roleid' => $roleSuperadmin->id,
        //         'permissionsid' => $permRoles->id,
        //     ],
        //     [
        //         'can_create' => true,
        //         'can_show' => true,
        //         'can_update' => true,
        //         'can_delete' => true,
        //         'can_update_status_penerimaan_berkas_ult' => false,
        //     ]
        // );

        // // Superadmin
        // $user = User::firstOrCreate(
        //     ['email' => 'superadmin@mail.com'],
        //     [
        //         'roleid' => $roleSuperadmin->id,
        //         'name' => 'Super Admin',
        //         'username' => 'superadmin',
        //         'phone' => '6281234567890',
        //         'password' => Hash::make('123'),
        //         'status_account' => null,
        //     ]
        // );

        // Settings::firstOrCreate(
        //     ['settingsid' => 1],
        //     [
        //         'app_name' => 'Sistem Penerima Layanan Tamu',
        //         'app_name_singkatan' => 'SPLT',
        //         'instansi' => 'Lembaga Layanan Pendidikan Tinggi Wilayah IV',
        //         'instansi_singkatan' => 'LLDIKTI WILAYAH IV',
        //         'theme_color' => '#1570e8',
        //         'link_tiktok' => 'https://www.tiktok.com/@lldiktiwilayah4',
        //         'link_x' => 'https://x.com/lldiktiwilayah4?s=09',
        //         'link_instagram' => 'https://www.instagram.com/lldiktiwilayah4?utm_medium=copy_link',
        //         'link_facebook' => 'https://www.facebook.com/lldiktiwilayah4/?tsid=0.24115179413463506&source=result',
        //         'link_youtube' => 'https://www.youtube.com/c/LLDIKTIWILAYAH4',
        //     ]
        // );

        // // Jenis Pelayanan
        // \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Instagram']);
        // \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Whatsapp']);
        // \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Email']);
        // \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => 'Lapor']);
        // \App\Models\PlatformPengaduan::firstOrCreate(['nama_platform' => '4Empat']);

        // // Kategori Tamu
        // \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Umum']);
        // \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Mahasiswa']);
        // \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Dosen']);
        // \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Yayasan']);
        // \App\Models\KategoriTamu::firstOrCreate(['nama_kategori' => 'Lembaga']);

        // // Klasifikasi Layanan
        // \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Konflik Jabatan']);
        // \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Perundungan']);
        // \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => 'Gratifikasi']);

        // // Jenis Layanan
        // \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Pengaduan Pelayanan Publik']);
        // \App\Models\JenisLayanan::firstOrCreate(['nama_layanan' => 'Konsultasi']);

        // // Status Pengaduan
        // \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Buka']);
        // \App\Models\StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => 'Tutup']);

        // // Status Tindak Lanjut
        // \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Sudah Ditindaklanjut']);
        // \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => 'Belum Ditindaklanjut']);
        // \App\Models\StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => '-']);

        // // Tim Kerja
        // \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'PPM']);
        // \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'DIPP']);
        // \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'HKT']);
        // \App\Models\TimKerja::firstOrCreate(['nama_tim' => 'KLSP']);
        // \App\Models\TimKerja::firstOrCreate(['nama_tim' => '-']);

        // // Penanggung Jawab Kegiatan
        // \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Staff']);
        // \App\Models\PJKegiatan::firstOrCreate(['nama_pj' => 'Operator']);

        echo "Seeding Data Berhasil...! \n";
    }
}
