<?php

namespace App\Imports;

use App\Models\LayananULT;
use App\Models\TandaTerima;
use App\Models\User;
use App\Models\KlasifikasiLayanan;
use App\Models\TimKerja;
use App\Models\JenisLayanan;
use App\Models\KategoriPelapor;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

// Pastikan heading default di-slug agar "Nama Instansi" => nama_instansi, dll.
HeadingRowFormatter::default('slug');

class LayananULTImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Slug heading sudah dilakukan otomatis oleh HeadingRowFormatter
        $normalized = collect($row)
            ->mapWithKeys(function($v,$k){ return [strtolower(trim($k)) => is_string($v)? trim($v): $v]; })
            ->all();

        // Alias mapping dari header yang diberikan user ke key internal
        $aliasMap = [
            'no' => null, // diabaikan
            'pegawai' => 'nama_akun_pegawai',
            'jenis_layanan' => 'nama_jenis_layanan',
            'ajukan_berkas' => 'dokumen',
            'kekurangan_berkas' => 'kekurangan',
            'tanggal' => 'tanggal_masuk',
        ];
        foreach ($aliasMap as $from => $to) {
            if ($to === null) { unset($normalized[$from]); continue; }
            if (!array_key_exists($to, $normalized) && array_key_exists($from, $normalized)) {
                $normalized[$to] = $normalized[$from];
            }
        }

        $user = User::where('name', $normalized['nama_akun_pegawai'] ?? null)->first();
        if (!$user) { return null; }

        // Resolve klasifikasi layanan (opsional di sheet lama)
        $klasifikasiName = $normalized['klasifikasi_layanan'] ?? null;
        $klasifikasi = $klasifikasiName ? KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $klasifikasiName]) : null;

        // Resolve jenis layanan (opsional), default ke Pengaduan bila tertulis 'Pengaduan'
        $jenisName = $normalized['nama_jenis_layanan'] ?? null;
        $jenis = $jenisName ? JenisLayanan::firstOrCreate(['nama_layanan' => $jenisName]) : null;

        // Resolve kategori pelapor (opsional)
        $kategoriName = $normalized['kategori_pelapor'] ?? null;
        $kategori = $kategoriName ? KategoriPelapor::firstOrCreate(['nama_kategori' => $kategoriName]) : null;

        $timName = $normalized['tim_kerja'] ?? null;
        $timKerja = $timName ? TimKerja::firstOrCreate(['nama_tim' => $timName]) : null;

        $dokumenFlag = strtoupper($normalized['dokumen'] ?? '') === 'YA' ? 'YA' : 'TIDAK';

        $isPengaduan = false;
        if ($jenis && strcasecmp($jenis->nama_layanan, 'Pengaduan') === 0) {
            $isPengaduan = true;
        }

        $layanan = new LayananULT([
            'userid' => $user->id,
            'jenislayananid' => $jenis?->id,
            'kategoripelaporid' => $kategori?->id,
            'klasifikasilayananid' => $klasifikasi?->id,
            'timkerjaid' => $timKerja?->id,
            'statuspengaduanid' => $isPengaduan ? ($normalized['status_pengaduan_id'] ?? null) : null,
            'statustindaklanjutid' => $isPengaduan ? ($normalized['status_tindaklanjut_id'] ?? null) : null,
            'tanggal_masuk' => $normalized['tanggal_masuk'] ?? now()->format('Y-m-d'),
            'nama' => $normalized['nama'] ?? null,
            'nama_instansi' => $normalized['nama_instansi'] ?? null,
            'dokumen' => $dokumenFlag,
            'signature_menyerahkan' => $normalized['signature_menyerahkan'] ?? null,
            'signature_penerima' => $normalized['signature_penerima'] ?? null,
            'tanggal_penyelesaian_pengaduan' => $isPengaduan ? ($normalized['tanggal_penyelesaian_pengaduan'] ?? null) : null,
            'deskripsi_layanan' => $isPengaduan ? null : ($normalized['deskripsi_layanan'] ?? null),
            'deskripsi_pengaduan' => $isPengaduan ? ($normalized['deskripsi_pengaduan'] ?? null) : null,
            'deskripsi_penyelesaian_pengaduan' => $isPengaduan ? ($normalized['deskripsi_penyelesaian_pengaduan'] ?? null) : null,
            'tanggal_tindaklanjut' => $normalized['tanggal_tindaklanjut'] ?? null,
            'deskripsi_tindaklanjut' => $normalized['deskripsi_tindaklanjut'] ?? null,
        ]);
        $layanan->save();

        if ($dokumenFlag === 'YA') {
            $namaBerkas = $normalized['nama_berkas'] ?? null;
            $jumlahBerkas = $normalized['jumlah_berkas'] ?? null;
            $kelengkapan = $normalized['kelengkapan'] ?? null;
            $kekurangan = $normalized['kekurangan'] ?? ($normalized['kekurangan_berkas'] ?? null);
            if ($namaBerkas || $jumlahBerkas || $kelengkapan || $kekurangan) {
                TandaTerima::create([
                    'layananultid' => $layanan->id,
                    'nama_berkas' => $namaBerkas,
                    'jumlah_berkas' => is_numeric($jumlahBerkas) ? (int)$jumlahBerkas : null,
                    'kelengkapan' => $kelengkapan,
                    'kekurangan' => $kekurangan,
                ]);
            }
        }

        return $layanan;
    }
}
