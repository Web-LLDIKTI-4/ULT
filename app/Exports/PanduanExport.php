<?php

namespace App\Exports;

use App\Models\Panduan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PanduanExport implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize
{
    /**
     * Retrieve collection of data for export
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Panduan::orderBy('created_at', 'desc')->get()->map(function ($item, $index) {
            return [
                $index + 1,
                $item->judul,
                $item->deskripsi,
            ];
        });
    }

    /**
     * Define column headings
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Deskripsi',
        ];
    }

    /**
     * Register events for additional worksheet formatting
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $headerRange = 'A1:C1';
                $dataRange = "A1:C{$highestRow}";

                // Header styles: bold, centered, with background color
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4472C4'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Data rows borders
                if ($highestRow > 1) {
                    $sheet->getStyle($dataRange)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'CCCCCC'],
                            ],
                        ],
                    ]);
                }

                // Set header row height
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Center align No column for all data rows
                if ($highestRow > 1) {
                    $sheet->getStyle("A2:A{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Wrap text for Deskripsi column
                    $sheet->getStyle("C2:C{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);

                    // Vertical center alignment for all data
                    $sheet->getStyle("A2:C{$highestRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                // Freeze first row (header)
                $sheet->freezePane('A2');
            },
        ];
    }
}
