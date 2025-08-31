<?php

namespace App\Exports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PengajuanExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Pengusul',
            'Tanggal',
            'Perihal',
            'Deskripsi',
            'Pelaksanaan',
            'Tempat Pertemuan',
            'Link Meeting',
            'Catatan',
        ];
    }

    public function collection()
    {
        return PengajuanAudiensi::all()->map(function($item) {
            return [
                'userid' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal,
                'perihal' => $item->perihal,
                'deskripsi' => $item->deskripsi,
                'pelaksanaan' => $item->pelaksanaan,
                'tempat_pertemuan' => $item->tempat_pertemuan ?? null,
                'link_meeting' => $item->link_meeting ?? null,
                'catatan' => $item->catatan,
            ];
        });
    }
}
