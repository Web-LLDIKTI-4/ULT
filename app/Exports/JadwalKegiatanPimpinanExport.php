<?php

namespace App\Exports;

use Illuminate\Contracts\Auth\Authenticatable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JadwalKegiatanPimpinanExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    protected Authenticatable $user;

    protected array $filters;

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();
    }

    public function collection()
    {
        $query = \App\Models\JadwalKegiatanPimpinan::query();

        // Filter by user if not admin
        if ($this->user->id != 1) {
            $query->where('userid', $this->user->id);
        }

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
                $q->where('nama_kegiatan', 'like', "%$search%")
                    ->orWhere('tempat_kegiatan', 'like', "%$search%")
                    ->orWhere('keterangan', 'like', "%$search%");
            });
        }

        return $query->orderBy('tanggal_mulai_acara', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kegiatan',
            'Tanggal Mulai Acara',
            'Jam Mulai Acara',
            'Tanggal Selesai Acara',
            'Jam Selesai Acara',
            'Tempat Kegiatan',
            'Keterangan',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->nama_kegiatan,
            $row->tanggal_mulai_acara ? \Carbon\Carbon::parse($row->tanggal_mulai_acara)->format('d-m-Y') : '',
            $row->tanggal_mulai_acara ? \Carbon\Carbon::parse($row->tanggal_mulai_acara)->format('H:i') : '',
            $row->tanggal_selesai_acara ? \Carbon\Carbon::parse($row->tanggal_selesai_acara)->format('d-m-Y') : '',
            $row->tanggal_selesai_acara ? \Carbon\Carbon::parse($row->tanggal_selesai_acara)->format('H:i') : '',
            $row->tempat_kegiatan,
            $row->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $headerRange = 'A1:H1';
        $highestRow = $sheet->getHighestRow();
        $dataRange = "A1:H{$highestRow}";

        // Header styles
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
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

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Set header row height
                $sheet->getRowDimension(1)->setRowHeight(30);

                if ($highestRow > 1) {
                    // Center align No column
                    $sheet->getStyle("A2:A{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Center align time columns
                    $sheet->getStyle("D2:D{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("F2:F{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Wrap text for keterangan column
                    $sheet->getStyle("H2:H{$highestRow}")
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
