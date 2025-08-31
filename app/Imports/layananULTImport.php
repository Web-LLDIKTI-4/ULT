<?php

namespace App\Imports;

use App\Models\LayananULT;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class layananULTImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $users = \App\Models\User::where('name', $row['nama_akun_pegawai'])->first();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $row['jenis_layanan']]);
        $tim_kerja = \App\Models\TimKerja::firstOrCreate(['nama_tim' => $row['tim_kerja']]);

        return new LayananULT([
            'userid' => $users->id,
            'klasifikasilayananid' => $klasifikasi_layanan->id,
            'timkerjaid' => $tim_kerja->id,
            'tanggal' => $row['tanggal'],
            'nama' => $row['nama'],
            'asal' => $row['asal'],
            'tujuan' => $row['tujuan'],
            'deskripsi' => $row['deskripsi'],
            'bukti_tindaklanjut' => $row['bukti_tindaklanjut']
        ]);
    }
}
