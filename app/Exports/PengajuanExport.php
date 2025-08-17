<?php

namespace App\Exports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PengajuanExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return PengajuanAudiensi::all()->map(function($item) {
            return [
                'userid' => $item->user->name ?? '-',
                'tanggal_pertemuan' => $item->tanggal_pertemuan,
                'waktu_pertemuan_start' => $item->waktu_pertemuan_start,
                'waktu_pertemuan_end' => $item->waktu_pertemuan_end,
                'perihal' => $item->perihal,
                'deskripsi' => $item->deskripsi,
                'status' => $item->status,
                'tempat_pertemuan' => $item->tempat_pertemuan,
                'created_at' => $item->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Pengusul',
            'Tanggal Pertemuan',
            'Waktu Pertemuan Mulai',
            'Waktu Pertemuan Selesai',
            'Perihal',
            'Deskripsi',
            'Status',
            'Tempat Pertemuan',
            'Tanggal Diajukan'
        ];
    }
}
