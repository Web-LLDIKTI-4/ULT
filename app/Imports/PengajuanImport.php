<?php
namespace App\Imports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengajuanImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $users = \App\Models\User::where('name', $row['userid'])->first();
        return new PengajuanAudiensi([
                'userid' => $users?->id,
                'tanggal_pertemuan' => $row['tanggal_pertemuan'],
                'waktu_pertemuan_start' => $row['waktu_pertemuan_start'],
                'waktu_pertemuan_end' => $row['waktu_pertemuan_end'],
                'perihal' => $row['perihal'],
                'deskripsi' => $row['deskripsi'],
                'status' => $row['status'],
                'tempat_pertemuan' => $row['tempat_pertemuan']
            ]);
    }
}