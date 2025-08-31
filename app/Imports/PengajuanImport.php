<?php
namespace App\Imports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengajuanImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $user = \App\Models\User::where('name', $row['nama_pengusul'])->first();
        return new PengajuanAudiensi([
            'userid' => $user->id,
            'status' => 'approved',
            'tanggal' => $row['tanggal'],
            'perihal' => $row['perihal'],
            'pelaksanaan' => $row['pelaksanaan'],
            'deskripsi' => $row['deskripsi'],
            'tempat_pertemuan' => $row['tempat_pertemuan'] ?? null,
            'link_meeting' => $row['link_meeting'] ?? null,
            'catatan' => $row['catatan_penolakkan'],
        ]);
    }
}