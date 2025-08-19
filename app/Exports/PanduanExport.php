<?php

namespace App\Exports;

use App\Models\Panduan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PanduanExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * Define the headings for the export.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'judul',
            'deskripsi'
        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Panduan::all()->map(function($item) {
            return [
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
            ];
        });
    }
}
