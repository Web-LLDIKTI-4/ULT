<?php

namespace App\Imports;

use App\Models\KlasifikasiLayanan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KlasifikasiLayananImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return KlasifikasiLayanan::updateOrCreate(
            [
                'id' => $row['id']
            ],
            [
                'nama_klasifikasi' => $row['nama_klasifikasi'],
            ]
        );
    }
}
