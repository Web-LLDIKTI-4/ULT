<?php

namespace App\Imports;

use App\Exceptions\ImportException;
use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\KategoriInformasi;
use Illuminate\Support\Collection;

/**
 * Import Buku Register Pelayanan Informasi Publik
 * 
 * Header columns from Export (must match):
 * - No, Nomor Register, Nama Pemohon, Asal Pemohon, Kontak Pemohon
 * - Kategori Informasi, Informasi yang Diminta, Tujuan Permintaan Informasi
 * - Tanggal Permintaan Informasi, Tanggal Tanggapan Permohonan
 * - Tanggal Penerimaan Keberatan, Alasan Pengajuan Keberatan
 * - Tanggal Pemberian dan Tanggapan, Komisi Informasi, PTUN (Banding), MA (Kasasi)
 */
class BukuRegisterImport extends BaseImport
{
    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching (sesuai export headers)
        $nomorRegister = $this->colString($row, ['nomor_register', 'nomor-register', 'Nomor Register']);
        $namaPemohon = $this->colString($row, ['nama_pemohon', 'nama-pemohon', 'Nama Pemohon']);
        $asalPemohon = $this->colString($row, ['asal_pemohon', 'asal-pemohon', 'Asal Pemohon']);
        $kontakPemohon = $this->colString($row, ['kontak_pemohon', 'kontak-pemohon', 'Kontak Pemohon']);
        $kategoriInformasiName = $this->colString($row, ['kategori_informasi', 'kategori-informasi', 'Kategori Informasi']);
        $informasiYangDiminta = $this->colString($row, ['informasi_yang_diminta', 'informasi-yang-diminta', 'Informasi yang Diminta', 'Informasi Yang Diminta']);
        $tujuanPermintaan = $this->colString($row, ['tujuan_permintaan_informasi', 'tujuan-permintaan-informasi', 'Tujuan Permintaan Informasi']);
        
        // Dates - parse from various formats
        $tanggalPermintaan = $this->parseDate($this->col($row, ['tanggal_permintaan_informasi', 'tanggal-permintaan-informasi', 'Tanggal Permintaan Informasi']));
        $tanggalTanggapan = $this->parseDate($this->col($row, ['tanggal_tanggapan_permohonan', 'tanggal-tanggapan-permohonan', 'Tanggal Tanggapan Permohonan']));
        $tanggalKeberatan = $this->parseDate($this->col($row, ['tanggal_penerimaan_keberatan', 'tanggal-penerimaan-keberatan', 'Tanggal Penerimaan Keberatan']));
        $tanggalPemberian = $this->parseDate($this->col($row, ['tanggal_pemberian_dan_tanggapan', 'tanggal-pemberian-dan-tanggapan', 'Tanggal Pemberian dan Tanggapan', 'Tanggal Pemberian Dan Tanggapan']));
        
        $alasanKeberatan = $this->colString($row, ['alasan_pengajuan_keberatan', 'alasan-pengajuan-keberatan', 'Alasan Pengajuan Keberatan']);
        $komisiInformasi = $this->colString($row, ['komisi_informasi', 'komisi-informasi', 'Komisi Informasi']);
        $ptunBanding = $this->colString($row, ['ptun_banding', 'ptun-banding', 'PTUN (Banding)', 'ptun_banding']);
        $maKasasi = $this->colString($row, ['ma_kasasi', 'ma-kasasi', 'MA (Kasasi)', 'ma_kasasi']);

        // Validate required fields
        $this->validateRequired([
            'nama_pemohon' => $namaPemohon,
            'asal_pemohon' => $asalPemohon,
        ], [
            'nama_pemohon' => 'Nama Pemohon',
            'asal_pemohon' => 'Asal Pemohon',
        ]);

        // Find or create kategori informasi
        $kategoriInformasiId = null;
        if ($kategoriInformasiName !== '') {
            $kategoriInformasi = KategoriInformasi::firstOrCreate([
                'nama_kategori_informasi' => $kategoriInformasiName
            ]);
            $kategoriInformasiId = $kategoriInformasi->id;
        }

        // Create record
        BukuRegisterPelayananInformasiPublik::create([
            'userid' => $this->currentUserId,
            'kategoriinformasiid' => $kategoriInformasiId,
            'nomor_register' => $nomorRegister ?: null,
            'nama_pemohon' => $namaPemohon,
            'asal_pemohon' => $asalPemohon,
            'kontak_pemohon' => $kontakPemohon ?: null,
            'informasi_yang_diminta' => $informasiYangDiminta ?: null,
            'tujuan_permintaan_informasi' => $tujuanPermintaan ?: null,
            'tanggal_permintaan_informasi' => $tanggalPermintaan,
            'tanggal_tanggapan_permohonan' => $tanggalTanggapan,
            'tanggal_penerimaan_keberatan' => $tanggalKeberatan,
            'alasan_pengajuan_keberatan' => $alasanKeberatan ?: null,
            'tanggal_pemberian_dan_tanggapan' => $tanggalPemberian,
            'komisi_informasi' => $komisiInformasi ?: null,
            'ptun_banding' => $ptunBanding ?: null,
            'ma_kasasi' => $maKasasi ?: null,
        ]);
    }
}
