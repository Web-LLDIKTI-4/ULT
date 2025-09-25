<?php

namespace App\Exports;

use App\Models\PengajuanAudiensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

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

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                // Header style
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => [ 'bold' => true ],
                    'alignment' => [ 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER ],
                    'fill' => [ 'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE2EFDA'] ],
                    'borders' => [ 'allBorders' => [ 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN ]]
                ]);
                // Center number column
                $sheet->getStyle("A2:A{$highestRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                // Auto wrap for text columns (optional for long description)
                $sheet->getStyle("D2:D{$highestRow}")->getAlignment()->setWrapText(true);
            }
        ];
    }
}
