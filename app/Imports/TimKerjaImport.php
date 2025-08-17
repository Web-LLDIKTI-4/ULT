<?php

namespace App\Imports;

use App\Models\TimKerja;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TimKerjaImport implements ToModel, WithHeadingRow
{
    
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return TimKerja::updateOrCreate([
            'id' => $row['id']
        ],[
                'nama_tim' => $row['nama_tim']
        ]);
    }
}
