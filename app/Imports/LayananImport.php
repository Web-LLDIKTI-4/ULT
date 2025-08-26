<?php

namespace App\Imports;

use App\Models\Layanan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LayananImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $users = \App\Models\User::where('name', $row['nama_akun_pegawai'])->first();
        $jenis_pelayanan = \App\Models\JenisPelayanan::firstOrCreate(['nama_jenis_pelayanan' => $row['jenis_pelayanan']]);
        $kategori_pelapor = \App\Models\KategoriPelapor::firstOrCreate(['nama_kategori' => $row['kategori_pelapor']]);
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $row['jenis_layanan']]);
        $status_layanan = \App\Models\StatusLayanan::firstOrCreate(['nama_status' => $row['status']]);
        $tim_kerja = \App\Models\TimKerja::firstOrCreate(['nama_tim' => $row['tim_kerja']]);

        return new Layanan([
            'userid' => $users?->id,
            'jenispelayananid' => $jenis_pelayanan?->id,
            'kategoripelaporid' => $kategori_pelapor?->id,
            'klasifikasilayananid' => $klasifikasi_layanan?->id,
            'statuslayananid' => $status_layanan?->id,
            'timkerjaid' => $tim_kerja?->id,
            'tanggal' => $row['tanggal'],
            'nama' => $row['nama'],
            'deskripsi' => $row['deskripsi'],
            'bukti_tindaklanjut' => $row['bukti_tindaklanjut'],
            'tanggal_tindaklanjut' => $row['tanggal_tindaklanjut'],
        ]);
    }
}
