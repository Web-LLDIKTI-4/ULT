<?php

namespace App\Imports;

use App\Models\KategoriPelapor;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KategoriPelaporImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return KategoriPelapor::updateOrCreate([
            'id' => $row['id']
        ], [
            'nama_kategori' => $row['nama_kategori']
        ]);
    }

    
}
