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
            SettingSeeder::class,
            PermissionsSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
        ]);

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
