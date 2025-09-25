<?php

namespace App\Imports;

use App\Models\LayananULT;
use App\Models\TandaTerima;
use App\Models\User;
use App\Models\KlasifikasiLayanan;
use App\Models\TimKerja;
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
            'jenis_layanan' => 'klasifikasi_layanan',
            'ajukan_berkas' => 'dokumen',
            'kekurangan_berkas' => 'kekurangan',
        ];
        foreach ($aliasMap as $from => $to) {
            if ($to === null) { unset($normalized[$from]); continue; }
            if (!array_key_exists($to, $normalized) && array_key_exists($from, $normalized)) {
                $normalized[$to] = $normalized[$from];
            }
        }

        $user = User::where('name', $normalized['nama_akun_pegawai'] ?? null)->first();
        if (!$user) { return null; }

        $klasifikasi = KlasifikasiLayanan::firstOrCreate([
            'nama_klasifikasi' => $normalized['klasifikasi_layanan'] ?? ($normalized['jenis_layanan'] ?? 'Tidak Diketahui')
        ]);
        $timKerja = TimKerja::firstOrCreate(['nama_tim' => $normalized['tim_kerja'] ?? 'Tidak Diketahui']);

        $dokumenFlag = strtoupper($normalized['dokumen'] ?? '') === 'YA' ? 'YA' : 'TIDAK';

        $layanan = new LayananULT([
            'userid' => $user->id,
            'klasifikasilayananid' => $klasifikasi->id,
            'timkerjaid' => $timKerja->id,
            'tanggal' => $normalized['tanggal'] ?? now()->format('Y-m-d'),
            'nama' => $normalized['nama'] ?? null,
            'nama_instansi' => $normalized['nama_instansi'] ?? null,
            'perihal' => $normalized['perihal'] ?? null,
            'bukti_tindaklanjut' => $normalized['bukti_tindak_lanjut'] ?? null,
            'deskripsi_layanan' => $normalized['deskripsi_layanan'] ?? null,
            'deskripsi_pengaduan' => $normalized['deskripsi_pengaduan'] ?? null,
            'dokumen' => $dokumenFlag,
            'signature' => null,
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
