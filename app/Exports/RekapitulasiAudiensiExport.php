<?php

namespace App\Exports;

use App\Models\RekapitulasiAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapitulasiAudiensiExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();
    }

    /**
     * Retrieve collection of data for export
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = RekapitulasiAudiensi::with('user');
        
        // Filter berdasarkan IDs jika ada (data yang visible di tabel setelah filter)
        if (! empty($this->filters['ids'])) {
            $ids = is_string($this->filters['ids']) 
                ? explode(',', $this->filters['ids']) 
                : $this->filters['ids'];
            $query->whereIn('id', $ids);
        }
        // Filter jika ada search query (fallback jika tidak ada ids)
        elseif (! empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_tamu', 'like', "%$search%")
                    ->orWhere('asal_tamu', 'like', "%$search%")
                    ->orWhere('perihal', 'like', "%$search%")
                    ->orWhere('catatan', 'like', "%$search%");
            });
        }
        
        $data = $query->orderBy('created_at', 'desc')->get();

        $rows = [];
        $no = 1;

        foreach ($data as $item) {
            $rows[] = [
                $no++,
                $item->user ? $item->user->name : '',
                $item->nama_tamu,
                $item->asal_tamu,
                $item->kontak,
                \Carbon\Carbon::parse($item->tanggal_audiensi)->format('d-m-Y'),
                $item->perihal,
                $item->catatan,
            ];
        }

        return collect($rows);
    }

    /**
     * Define column headings
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Sekretaris',
            'Nama Tamu',
            'Asal Tamu',
            'Kontak',
            'Tanggal Audiensi',
            'Perihal',
            'Catatan',
        ];
    }

    /**
     * Apply styles to worksheet
     *
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        $headerRange = 'A1:H1';
        $highestRow = $sheet->getHighestRow();
        $dataRange = "A1:H{$highestRow}";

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

        return [];
    }

    /**
     * Register events for additional worksheet formatting
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Set header row height
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Center align No column for all data rows
                if ($highestRow > 1) {
                    $sheet->getStyle("A2:A{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Wrap text for long content columns
                if ($highestRow > 1) {
                    $sheet->getStyle("G2:H{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);

                    // Vertical center alignment for all data
                    $sheet->getStyle("A2:H{$highestRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                // Freeze first row (header)
                $sheet->freezePane('A2');
            },
        ];
    }
}
