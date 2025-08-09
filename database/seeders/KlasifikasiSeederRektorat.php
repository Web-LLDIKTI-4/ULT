<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KlasifikasiSeederRektorat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus klasifikasi lama
        // Hapus constraint sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('klasifikasi')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $klasifikasi = [
            // AKADEMIK
            [
                'id_klasifikasi' => 1,
                'kode_klasifikasi' => 'AK.01.00',
                'jenis_dokumen' => 'Kurikulum dan Pembelajaran',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'Bag. Akademik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 2,
                'kode_klasifikasi' => 'AK.02.00',
                'jenis_dokumen' => 'Evaluasi dan Penilaian',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 3,
                'retensi_inaktif' => 5,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Akademik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 3,
                'kode_klasifikasi' => 'AK.03.00',
                'jenis_dokumen' => 'Registrasi Mahasiswa',
                'klasifikasi_keamanan' => 'Terbatas',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 15,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'Bag. Akademik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // KEPEGAWAIAN
            [
                'id_klasifikasi' => 4,
                'kode_klasifikasi' => 'KP.01.00',
                'jenis_dokumen' => 'Pengangkatan dan Penempatan',
                'klasifikasi_keamanan' => 'Terbatas',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 20,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'Bag. Kepegawaian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 5,
                'kode_klasifikasi' => 'KP.02.00',
                'jenis_dokumen' => 'Mutasi dan Promosi',
                'klasifikasi_keamanan' => 'Terbatas',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'Bag. Kepegawaian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // KEUANGAN
            [
                'id_klasifikasi' => 6,
                'kode_klasifikasi' => 'KU.01.00',
                'jenis_dokumen' => 'Anggaran dan Perencanaan',
                'klasifikasi_keamanan' => 'Terbatas',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 20,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'Bag. Keuangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 7,
                'kode_klasifikasi' => 'KU.02.00',
                'jenis_dokumen' => 'Pembayaran dan Pengeluaran',
                'klasifikasi_keamanan' => 'Terbatas',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Keuangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // KEMAHASISWAAN
            [
                'id_klasifikasi' => 8,
                'kode_klasifikasi' => 'KM.01.00',
                'jenis_dokumen' => 'Beasiswa dan Bantuan',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Kemahasiswaan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 9,
                'kode_klasifikasi' => 'KM.02.00',
                'jenis_dokumen' => 'Organisasi Mahasiswa',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 3,
                'retensi_inaktif' => 5,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Kemahasiswaan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // UMUM
            [
                'id_klasifikasi' => 10,
                'kode_klasifikasi' => 'UM.01.00',
                'jenis_dokumen' => 'Surat Menyurat',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 11,
                'kode_klasifikasi' => 'UM.02.00',
                'jenis_dokumen' => 'Keamanan dan Ketertiban',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbatas',
                'akses_publik' => 'Tidak',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Musnah',
                'unit_pengolah' => 'Bag. Umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // PENELITIAN & PENGABDIAN
            [
                'id_klasifikasi' => 12,
                'kode_klasifikasi' => 'PP.01.00',
                'jenis_dokumen' => 'Proposal Penelitian',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'LPPM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_klasifikasi' => 13,
                'kode_klasifikasi' => 'PP.02.00',
                'jenis_dokumen' => 'Laporan Penelitian',
                'klasifikasi_keamanan' => 'Biasa',
                'hak_akses' => 'Terbuka',
                'akses_publik' => 'Ya',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 20,
                'retensi_keterangan' => 'Permanen',
                'unit_pengolah' => 'LPPM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($klasifikasi as $item) {
            DB::table('klasifikasi')->insert($item);
        }

        echo "✅ Klasifikasi rektorat berhasil dibuat!\n";
    }
}
