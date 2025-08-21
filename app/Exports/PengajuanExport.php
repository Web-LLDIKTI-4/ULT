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
                'waktu_pertemuan_mulai' => $item->waktu_pertemuan_mulai,
                'waktu_pertemuan_selesai' => $item->waktu_pertemuan_selesai,
                'perihal' => $item->perihal,
                'deskripsi' => $item->deskripsi,
                'status' => $item->status,
                'tempat_pertemuan' => $item->tempat_pertemuan,
                'catatan' => $item->catatan ?? null,
                'created_at' => $item->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Pengusul',
            'Waktu Pertemuan Mulai',
            'Waktu Pertemuan Selesai',
            'Perihal',
            'Deskripsi',
            'Status',
            'Tempat Pertemuan',
            'Catatan',
            'Tanggal Diajukan'
        ];
    }
}
