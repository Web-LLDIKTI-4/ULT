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
 * - Waktu Permintaan Informasi, Waktu dan Tanggapan Permohonan
 * - Waktu Penyelesaian Permintaan Informasi, Waktu Penerimaan Keberatan
 * - Alasan Pengajuan Keberatan, Waktu Pemberian dan Tanggapan dan Keberatan
 * - Waktu Penyelesaian Keberatan, Komisi Informasi, PTUN (Banding), MA (Kasasi), Status Permohonan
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
        $waktuPermintaanRaw = $this->col($row, ['waktu_permintaan_informasi', 'waktu-permintaan-informasi', 'Waktu Permintaan Informasi']);
        $waktuTanggapanRaw = $this->col($row, ['waktu_dan_tanggapan_permohonan', 'waktu-dan-tanggapan-permohonan', 'Waktu dan Tanggapan Permohonan']);
        
        // Parse to string format for database
        $waktuPermintaan = $this->parseDate($waktuPermintaanRaw);
        $waktuTanggapan = $this->parseDate($waktuTanggapanRaw);
        
        // Calculate working days (exclude Saturday & Sunday) for Waktu Penyelesaian Permintaan
        $waktuPenyelesaianPermintaan = null;
        if ($waktuPermintaanRaw && $waktuTanggapanRaw) {
            try {
                $start = \Carbon\Carbon::parse($waktuPermintaanRaw);
                $end = \Carbon\Carbon::parse($waktuTanggapanRaw);
                $days = 0;
                
                while ($start->lte($end)) {
                    // Skip Saturday (6) and Sunday (0)
                    if ($start->dayOfWeek !== 0 && $start->dayOfWeek !== 6) {
                        $days++;
                    }
                    $start->addDay();
                }
                
                $waktuPenyelesaianPermintaan = $days;
            } catch (\Exception $e) {
                // If parsing fails, leave it null
            }
        }
        
        $waktuPenyelesaian = $this->parseDate($this->col($row, ['waktu_penyelesaian_permintaan_informasi', 'waktu-penyelesaian-permintaan-informasi', 'Waktu Penyelesaian Permintaan Informasi']));
        
        $waktuKeberatanRaw = $this->col($row, ['waktu_penerimaan_keberatan', 'waktu-penerimaan-keberatan', 'Waktu Penerimaan Keberatan']);
        $waktuPemberianRaw = $this->col($row, ['waktu_pemberian_dan_tanggapan_dan_keberatan', 'waktu-pemberian-dan-tanggapan-dan-keberatan', 'Waktu Pemberian dan Tanggapan dan Keberatan']);
        
        $waktuKeberatan = $this->parseDate($waktuKeberatanRaw);
        $waktuPemberian = $this->parseDate($waktuPemberianRaw);
        
        // Calculate working days (exclude Saturday & Sunday) for Waktu Penyelesaian Keberatan
        $waktuPenyelesaianKeberatan = null;
        if ($waktuKeberatanRaw && $waktuPemberianRaw) {
            try {
                $start = \Carbon\Carbon::parse($waktuKeberatanRaw)->startOfDay();
                $end = \Carbon\Carbon::parse($waktuPemberianRaw)->startOfDay();
                $days = 0;
                
                while ($start->lt($end)) {
                    // Skip Saturday (6) and Sunday (0)
                    if ($start->dayOfWeek !== 0 && $start->dayOfWeek !== 6) {
                        $days++;
                    }
                    $start->addDay();
                }
                
                $waktuPenyelesaianKeberatan = $days;
            } catch (\Exception $e) {
                // If parsing fails, leave it null
            }
        }
        
        $alasanKeberatan = $this->colString($row, ['alasan_pengajuan_keberatan', 'alasan-pengajuan-keberatan', 'Alasan Pengajuan Keberatan']);
        $komisiInformasi = $this->colString($row, ['komisi_informasi', 'komisi-informasi', 'Komisi Informasi']);
        $ptunBanding = $this->colString($row, ['ptun_banding', 'ptun-banding', 'PTUN (Banding)', 'ptun_banding']);
        $maKasasi = $this->colString($row, ['ma_kasasi', 'ma-kasasi', 'MA (Kasasi)', 'ma_kasasi']);
        $statusPermohonan = $this->colString($row, ['status_permohonan', 'status-permohonan', 'Status Permohonan']);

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
            'waktu_permintaan_informasi' => $waktuPermintaan,
            'waktu_dan_tanggapan_permohonan' => $waktuTanggapan,
            'waktu_penyelesaian_permintaan_informasi' => $waktuPenyelesaianPermintaan,
            'waktu_penerimaan_keberatan' => $waktuKeberatan,
            'alasan_pengajuan_keberatan' => $alasanKeberatan ?: null,
            'waktu_pemberian_dan_tanggapan_dan_keberatan' => $waktuPemberian,
            'waktu_penyelesaian_keberatan' => $waktuPenyelesaianKeberatan,
            'komisi_informasi' => $komisiInformasi ?: null,
            'ptun_banding' => $ptunBanding ?: null,
            'ma_kasasi' => $maKasasi ?: null,
            'status_permohonan' => $statusPermohonan ?: null,
        ]);
    }
}
