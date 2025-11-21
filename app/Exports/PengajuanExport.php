<?php

namespace App\Exports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PengajuanExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents
{
    protected array $filters;
    protected string $statusScope; // 'non_approved' | 'approved'

    public function __construct(?array $filters = [], string $statusScope = 'non_approved')
    {
        $this->filters = $filters ?? [];
        $this->statusScope = $statusScope;
    }

    public function headings(): array
    {
        return [
            'No',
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
        $query = PengajuanAudiensi::with('user');
        if ($this->statusScope === 'approved') {
            $query->where('status', 'approved');
        } else {
            $query->where('status', '!=', 'approved');
        }
        
        // Filter berdasarkan IDs jika ada (data yang visible di tabel setelah filter)
        if (!empty($this->filters['ids'])) {
            $ids = is_string($this->filters['ids']) 
                ? explode(',', $this->filters['ids']) 
                : $this->filters['ids'];
            $query->whereIn('id', $ids);
        } else {
            // Filter pencarian
            if (!empty($this->filters['query'])) {
                $search = $this->filters['query'];
                $query->where(function($q) use ($search) {
                    $q->where('perihal', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            }
            // Filter status (jika ada)
            if (!empty($this->filters['status'])) {
                $query->where('status', $this->filters['status']);
            }
        }
        // Sort
        if (!empty($this->filters['sort'])) {
            $query->orderBy('created_at', $this->filters['sort'] === 'newer' ? 'desc' : 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $rows = $query->get();
        $no = 1;
        return $rows->map(function($item) use (&$no) {
            return [
                'no' => $no++,
                'pengusul' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal,
                'perihal' => $item->perihal,
                'deskripsi' => $item->deskripsi,
                'pelaksanaan' => $item->pelaksanaan,
                'tempat_pertemuan' => $item->tempat_pertemuan ?? '-',
                'link_meeting' => $item->link_meeting ?? '-',
                'catatan' => $item->catatan ?? '-',
            ];
        });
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
                $headerRange = 'A1:I1';
                $dataRange = "A1:I{$highestRow}";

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

                    // Wrap text for long content columns
                    $sheet->getStyle("D2:E{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("I2:I{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);

                    // Vertical center alignment for all data
                    $sheet->getStyle("A2:I{$highestRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                // Freeze first row (header)
                $sheet->freezePane('A2');
            },
        ];
    }
}
