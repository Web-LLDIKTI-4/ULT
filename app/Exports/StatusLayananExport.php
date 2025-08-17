<?php

namespace App\Exports;

use App\Models\StatusLayanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StatusLayananExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'id',
            'nama_status',
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return StatusLayanan::all()->map(function($item) {
            return [
                'id' => $item->id,
                'nama_status' => $item->nama_status,
            ];
        });
    }
}
