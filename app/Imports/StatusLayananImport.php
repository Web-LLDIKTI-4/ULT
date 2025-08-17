<?php

namespace App\Imports;

use App\Models\StatusLayanan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StatusLayananImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return StatusLayanan::updateOrCreate([
            'id' => $row['id']
        ], [
            'nama_status' => $row['nama_status']
        ]);
    }
}
