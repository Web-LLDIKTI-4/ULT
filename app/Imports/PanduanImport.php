<?php

namespace App\Imports;

use App\Models\Panduan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PanduanImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Panduan([
            'judul' => $row['judul'],
            'deskripsi' => $row['deskripsi'],
        ]);
    }
}
