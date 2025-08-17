<?php

namespace App\Exports;

use App\Models\KlasifikasiLayanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class KlasifikasiLayananExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return array
    */
    public function headings(): array
    {
        return [
            'id',
            'nama_klasifikasi',
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return KlasifikasiLayanan::all()->map(function($item) {
            return [
                'id' => $item->id,
                'nama_klasifikasi' => $item->nama_klasifikasi,
            ];
        });
    }
}
