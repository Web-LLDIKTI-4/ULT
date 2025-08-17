<?php

namespace App\Exports;

use App\Models\TimKerja;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TimKerjaExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'id',
            'nama_tim',
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TimKerja::all()->map(function($item) {
            return [
                'id' => $item->id,
                'nama_tim' => $item->nama_tim,
            ];
        });
    }
}
