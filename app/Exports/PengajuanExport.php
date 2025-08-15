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
                'id' => $item->id,
                'userid' => $item->userid,
                'perihal' => $item->perihal,
                'pengusul' => $item->user->name ?? '-',
                'status' => $item->status,
                'tempat_pertemuan' => $item->tempat_pertemuan,
                'tanggal_pertemuan' => $item->tanggal_pertemuan,
                'waktu_pertemuan_start' => $item->waktu_pertemuan_start,
                'waktu_pertemuan_end' => $item->waktu_pertemuan_end,
                'deskripsi' => $item->deskripsi,
                'keterangan' => $item->keterangan,
                'created_at' => $item->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'id',
            'userid',
            'perihal',
            'pengusul',
            'status',
            'tempat_pertemuan',
            'tanggal_pertemuan',
            'waktu_pertemuan_start',
            'waktu_pertemuan_end',
            'deskripsi',
            'keterangan',
            'created_at',
        ];
    }
}
