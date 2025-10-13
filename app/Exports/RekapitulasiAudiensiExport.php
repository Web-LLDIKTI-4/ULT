<?php

namespace App\Exports;

use App\Models\RekapitulasiAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapitulasiAudiensiExport implements \Maatwebsite\Excel\Concerns\WithEvents, FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        $data = RekapitulasiAudiensi::with('user')->get();
        $rows = [];
        $no = 1;
        foreach ($data as $item) {
            $rows[] = [
                'nomor' => $no++,
                'user_name' => $item->user ? $item->user->name : '',
                'nama_tamu' => $item->nama_tamu,
                'asal_tamu' => $item->asal_tamu,
                'kontak' => $item->kontak,
                'tanggal_audiensi' => $item->tanggal_audiensi,
                'hasil' => $item->hasil,
                'catatan' => $item->catatan,
            ];
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama Sekretaris',
            'Nama Tamu',
            'Asal Tamu',
            'Kontak',
            'Tanggal Audiensi',
            'Hasil',
            'Catatan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $cellRange = 'A1:H1';
        $sheet->getStyle($cellRange)->getFont()->setBold(true);
        $sheet->getStyle($cellRange)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($cellRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('D9E1F2');
        // Center align for Nomor column
        $sheet->getStyle('A')->getAlignment()->setHorizontal('center');

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            \Maatwebsite\Excel\Events\AfterSheet::class => function (\Maatwebsite\Excel\Events\AfterSheet $event) {
                $sheet = $event->sheet;
                $sheet->getDelegate()->getColumnDimension('A')->setWidth(8);    // Nomor
                $sheet->getDelegate()->getColumnDimension('B')->setWidth(20);   // User Name
                $sheet->getDelegate()->getColumnDimension('C')->setWidth(20);   // Nama Tamu
                $sheet->getDelegate()->getColumnDimension('D')->setWidth(20);   // Asal Tamu
                $sheet->getDelegate()->getColumnDimension('E')->setWidth(18);   // Kontak
                $sheet->getDelegate()->getColumnDimension('F')->setWidth(16);   // Tanggal Audiensi
                $sheet->getDelegate()->getColumnDimension('G')->setWidth(25);   // Hasil
                $sheet->getDelegate()->getColumnDimension('H')->setWidth(30);   // Catatan
                // Center align for Nomor column
                $sheet->getDelegate()->getStyle('A:A')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
