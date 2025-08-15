<?php
namespace App\Imports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengajuanImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return PengajuanAudiensi::updateOrCreate(
            ['id' => $row['id']], // cari berdasarkan id
            [
                'userid' => $row['userid'],
                'perihal' => $row['perihal'],
                'status' => $row['status'],
                'tempat_pertemuan' => $row['tempat_pertemuan'],
                'tanggal_pertemuan' => $row['tanggal_pertemuan'],
                'waktu_pertemuan_start' => $row['waktu_pertemuan_start'],
                'waktu_pertemuan_end' => $row['waktu_pertemuan_end'],
                'deskripsi' => $row['deskripsi'],
                'keterangan' => $row['keterangan'],
                // field lain sesuai kebutuhan
            ]
        );
    }
}