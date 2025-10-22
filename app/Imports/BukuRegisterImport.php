<?php

namespace App\Imports;

use App\Exceptions\ImportException;
use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\KategoriInformasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BukuRegisterImport implements ToCollection, WithHeadingRow
{
    /**
     * Helper function to get column value with multiple possible keys
     */
    protected function col($row, array $keys)
    {
        foreach ($keys as $k) {
            if (isset($row[$k])) {
                return $row[$k];
            }
        }

        return null;
    }

    /**
     * @param  Collection  $collection
     */
    public function collection(Collection $rows)
    {
        $errors = [];
        $rowNum = 2; // Start from 2 considering header row
        foreach ($rows as $row) {
            // Skip empty rows
            if ($row->filter(fn($v) => !is_null($v) && $v !== '')->isEmpty()) {
                $rowNum++;
                continue;
            }

            try {
                // Get values with flexible column names
                $nomorRegister = $this->col($row, ['nomor_register', 'nomor-register', 'Nomor Register']);
                $namaPemohon = $this->col($row, ['nama_pemohon', 'nama-pemohon', 'Nama Pemohon']);
                $alamatPemohon = $this->col($row, ['alamat_pemohon', 'alamat-pemohon', 'Alamat Pemohon']);
                $kontakPemohon = $this->col($row, ['kontak_pemohon', 'kontak-pemohon', 'Kontak Pemohon']);
                $kategoriInformasiName = trim((string) $this->col($row, ['kategori_informasi', 'kategori-informasi', 'Kategori Informasi']));
                $informasiYangDiminta = $this->col($row, ['informasi_yang_diminta', 'informasi-yang-diminta', 'Informasi Yang Diminta']);
                $tujuanPermintaan = $this->col($row, ['tujuan_permintaan_informasi', 'tujuan-permintaan-informasi', 'Tujuan Permintaan Informasi']);
                $tanggalPermintaan = $this->col($row, ['tanggal_permintaan_informasi', 'tanggal-permintaan-informasi', 'Tanggal Permintaan Informasi']);
                $tanggalTanggapan = $this->col($row, ['tanggal_tanggapan_permohonan', 'tanggal-tanggapan-permohonan', 'Tanggal Tanggapan Permohonan']);
                $tanggalKeberatan = $this->col($row, ['tanggal_penerimaan_keberatan', 'tanggal-penerimaan-keberatan', 'Tanggal Penerimaan Keberatan']);
                $alasanKeberatan = $this->col($row, ['alasan_pengajuan_keberatan', 'alasan-pengajuan-keberatan', 'Alasan Pengajuan Keberatan']);
                $tanggalPemberian = $this->col($row, ['tanggal_pemberian_dan_tanggapan', 'tanggal-pemberian-dan-tanggapan', 'Tanggal Pemberian Dan Tanggapan']);
                $komisiInformasi = $this->col($row, ['komisi_informasi', 'komisi-informasi', 'Komisi Informasi']);
                $ptunBanding = $this->col($row, ['ptun_banding', 'ptun-banding', 'PTUN (Banding)']);
                $maKasasi = $this->col($row, ['ma_kasasi', 'ma-kasasi', 'MA (Kasasi)']);

                // Find or create kategori informasi
                $kategoriInformasiId = null;
                if ($kategoriInformasiName !== '') {
                    $kategoriInformasi = KategoriInformasi::firstOrCreate(['nama_kategori_informasi' => $kategoriInformasiName]);
                    $kategoriInformasiId = $kategoriInformasi->id;
                }

                $data = [
                    'userid' => auth()->id(),
                    'kategoriinformasiid' => $kategoriInformasiId,
                    'nomor_register' => $nomorRegister,
                    'nama_pemohon' => $namaPemohon,
                    'alamat_pemohon' => $alamatPemohon,
                    'kontak_pemohon' => $kontakPemohon,
                    'informasi_yang_diminta' => $informasiYangDiminta,
                    'tujuan_permintaan_informasi' => $tujuanPermintaan,
                    'tanggal_permintaan_informasi' => $tanggalPermintaan,
                    'tanggal_tanggapan_permohonan' => $tanggalTanggapan,
                    'tanggal_penerimaan_keberatan' => $tanggalKeberatan,
                    'alasan_pengajuan_keberatan' => $alasanKeberatan,
                    'tanggal_pemberian_dan_tanggapan' => $tanggalPemberian,
                    'komisi_informasi' => $komisiInformasi,
                    'ptun_banding' => $ptunBanding,
                    'ma_kasasi' => $maKasasi,
                ];

                BukuRegisterPelayananInformasiPublik::create($data);
            } catch (\Exception $e) {
                $errors[] = 'Baris '.$rowNum.': '.$e->getMessage();
            }

            $rowNum++;
        }

        if (! empty($errors)) {
            throw new ImportException($errors, 'Terjadi kesalahan saat import data');
        }
    }
}
