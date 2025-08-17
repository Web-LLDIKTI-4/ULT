<?php

namespace App\Imports;

use App\Models\Layanan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengaduanImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $users = \App\Models\User::where('name', $row['userid'])->first();
        $kategori_pelapor = \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => $row['nama_kategori']]);
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $row['nama_klasifikasi']]);
        $status_layanan = \App\Models\StatusLayanan::firstOrCreate(['nama_status' => $row['nama_status']]);
        $tim_kerja = \App\Models\TimKerja::firstOrCreate(['nama_tim' => $row['nama_tim']]);

        return new Layanan([
            'userid' => $users?->id,
            'kategoripelaporid' => $kategori_pelapor?->id,
            'klasifikasilayananid' => $klasifikasi_layanan?->id,
            'statuslayananid' => $status_layanan?->id,
            'timkerjaid' => $tim_kerja?->id,
            'tanggal_masuk' => $row['tanggal_masuk'],
            'nama_pelapor' => $row['nama_pelapor'],
            'deskripsi_pengaduan' => $row['deskripsi_pengaduan'],
            'bukti_tindak_lanjut' => $row['bukti_tindak_lanjut'],
            'tanggal_tindak_lanjut' => $row['tanggal_tindak_lanjut'],
        ]);
    }
}
