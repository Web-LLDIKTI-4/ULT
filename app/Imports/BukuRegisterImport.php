<?php

namespace App\Imports;

use App\Models\BukuRegisterPelayananInformasiPublik;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BukuRegisterImport implements ToCollection, WithHeadingRow
{
    /**
     * @param  Collection  $collection
     */
    public function collection(Collection $rows)
    {
        $errors = [];
        $rowNum = 2; // Mulai dari 2 karena header di baris 1
        foreach ($rows as $row) {
            $data = [
                'nomor_register' => $row['nomor_register'] ?? $row[1] ?? null,
                'nama_pemohon' => $row['nama_pemohon'] ?? $row[2] ?? null,
                'alamat_pemohon' => $row['alamat_pemohon'] ?? $row[3] ?? null,
                'kontak_pemohon' => $row['kontak_pemohon'] ?? $row[4] ?? null,
                'informasi_yang_diminta' => $row['informasi_yang_diminta'] ?? $row[5] ?? null,
                'tujuan_permintaan_informasi' => $row['tujuan_permintaan_informasi'] ?? $row[6] ?? null,
                'tanggal_permintaan_informasi' => $row['tanggal_permintaan_informasi'] ?? $row[7] ?? null,
                'tanggal_tanggapan_permohonan' => $row['tanggal_tanggapan_permohonan'] ?? $row[8] ?? null,
                'tanggal_penerimaan_keberatan' => $row['tanggal_penerimaan_keberatan'] ?? $row[9] ?? null,
                'alasan_pengajuan_keberatan' => $row['alasan_pengajuan_keberatan'] ?? $row[10] ?? null,
                'tanggal_pemberian_dan_tanggapan' => $row['tanggal_pemberian_dan_tanggapan'] ?? $row[11] ?? null,
                'komisi_informasi' => $row['komisi_informasi'] ?? $row[12] ?? null,
                'ptun_banding' => $row['ptun_banding'] ?? $row[13] ?? null,
                'ma_kasasi' => $row['ma_kasasi'] ?? $row[14] ?? null,
            ];

            try {
                BukuRegisterPelayananInformasiPublik::create(['userid' => auth()->id()] + $data);
            } catch (\Exception $e) {
                $errors[] = 'Baris '.$rowNum.': Gagal menyimpan data. Kemungkinan duplikat atau error lain. '.$e->getMessage();
            }
        }

        if (! empty($errors)) {
            session()->flash('error', $errors);
        }
    }
}
