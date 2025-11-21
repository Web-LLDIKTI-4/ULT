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

class BukuRegisterExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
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
        $query = \App\Models\BukuRegisterPelayananInformasiPublik::query();
        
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
                $q->where('nomor_register', 'like', "%$search%")
                    ->orWhere('nama_pemohon', 'like', "%$search%")
                    ->orWhere('asal_pemohon', 'like', "%$search%")
                    ->orWhere('kontak_pemohon', 'like', "%$search%")
                    ->orWhere('informasi_yang_diminta', 'like', "%$search%")
                    ->orWhere('tujuan_permintaan_informasi', 'like', "%$search%")
                    ->orWhere('alasan_pengajuan_keberatan', 'like', "%$search%")
                    ->orWhere('komisi_informasi', 'like', "%$search%")
                    ->orWhere('ptun_banding', 'like', "%$search%")
                    ->orWhere('ma_kasasi', 'like', "%$search%")
                    ->orWhere('status_permohonan', 'like', "%$search%");
            });
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Register',
            'Nama Pemohon',
            'Asal Pemohon',
            'Kontak Pemohon',
            'Kategori Informasi',
            'Informasi yang Diminta',
            'Tujuan Permintaan Informasi',
            'Waktu Permintaan Informasi',
            'Waktu dan Tanggapan Permohonan',
            'Waktu Penyelesaian Permintaan Informasi',
            'Waktu Penerimaan Keberatan',
            'Alasan Pengajuan Keberatan',
            'Waktu Pemberian dan Tanggapan dan Keberatan',
            'Waktu Penyelesaian Keberatan',
            'Komisi Informasi',
            'PTUN (Banding)',
            'MA (Kasasi)',
            'Status Permohonan',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->nomor_register,
            $row->nama_pemohon,
            $row->asal_pemohon,
            $row->kontak_pemohon,
            $row->kategori_informasi->nama_kategori_informasi ?? '',
            $row->informasi_yang_diminta,
            $row->tujuan_permintaan_informasi,
            $row->waktu_permintaan_informasi ? \Carbon\Carbon::parse($row->waktu_permintaan_informasi)->format('d-m-Y') : '',
            $row->waktu_dan_tanggapan_permohonan ? \Carbon\Carbon::parse($row->waktu_dan_tanggapan_permohonan)->format('d-m-Y') : '',
            $row->waktu_penyelesaian_permintaan_informasi ? $row->waktu_penyelesaian_permintaan_informasi.' Hari' : '',
            $row->waktu_penerimaan_keberatan ? \Carbon\Carbon::parse($row->waktu_penerimaan_keberatan)->format('d-m-Y') : '',
            $row->alasan_pengajuan_keberatan,
            $row->waktu_pemberian_dan_tanggapan_dan_keberatan ? \Carbon\Carbon::parse($row->waktu_pemberian_dan_tanggapan_dan_keberatan)->format('d-m-Y') : '',
            $row->waktu_penyelesaian_keberatan ? $row->waktu_penyelesaian_keberatan.' Hari' : '',
            $row->komisi_informasi,
            $row->ptun_banding,
            $row->ma_kasasi,
            $row->status_permohonan,
        ];
    }

    /**
     * Apply styles to worksheet
     *
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        $headerRange = 'A1:S1';
        $highestRow = $sheet->getHighestRow();
        $dataRange = "A1:S{$highestRow}";

        // Header styles: bold, centered, with background color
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
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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

                    // Wrap text for long content columns
                    $sheet->getStyle("G2:H{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("L2:L{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);

                    // Vertical center alignment for all data
                    $sheet->getStyle("A2:S{$highestRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                // Freeze first row (header)
                $sheet->freezePane('A2');
            },
        ];
    }
}
