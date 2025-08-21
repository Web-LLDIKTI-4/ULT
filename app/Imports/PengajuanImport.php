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
                'waktu_pertemuan_mulai' => $row['waktu_pertemuan_mulai'],
                'waktu_pertemuan_selesai' => $row['waktu_pertemuan_selesai'],
                'perihal' => $row['perihal'],
                'deskripsi' => $row['deskripsi'],
                'status' => $row['status'],
                'catatan' => $row['catatan'] ?? null,
                'tempat_pertemuan' => $row['tempat_pertemuan'],
                'created_at' => $row['created_at']
            ]);
    }
}