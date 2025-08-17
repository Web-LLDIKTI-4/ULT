<?php

namespace App\Exports;

use App\Models\KategoriPelapor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class KategoriPelaporExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'id',
            'nama_kategori',
        ];
    }
    
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return KategoriPelapor::all()->map(function($item) {
            return [
                'id' => $item->id,
                'nama_kategori' => $item->nama_kategori
            ];
        });
    }
}
