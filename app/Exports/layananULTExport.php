<?php

namespace App\Exports;

use App\Models\LayananULT;
use Illuminate\Contracts\Auth\Authenticatable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LayananULTExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping, WithEvents
{
    protected Authenticatable $user;
    protected array $filters;
    protected int $rowNumber = 0;

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = collect($filters)
            ->map(fn($v)=> is_string($v)? trim($v): $v)
            ->reject(fn($v)=> $v === null || $v === '')
            ->toArray();
    }

    public function headings(): array
    {
        return [
            'No',
            'Pegawai',
            'Tanggal',
            'Nama',
            'Nama Instansi',
            'Perihal',
            'Jenis Layanan',
            'Deskripsi Layanan',
            'Deskripsi Pengaduan',
            'Tim Kerja',
            'Bukti Tindak Lanjut',
            'Ajukan Berkas',
            'Nama Berkas',
            'Jumlah Berkas',
            'Kelengkapan',
            'Kekurangan Berkas'
        ];
    }

    public function collection()
    {
        $query = LayananULT::with(['klasifikasi_layanan','tim_kerja','tanda_terima','user'])
            ->orderByDesc('created_at');

        $roleId = $this->user->roles->id ?? null;
        if (!in_array($roleId, [1,5])) {
            $query->where('userid', $this->user->id);
        }

        if (!empty($this->filters['klasifikasi'])) {
            $query->where('klasifikasilayananid', $this->filters['klasifikasi']);
        }
        if (!empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('deskripsi_layanan', 'like', "%{$search}%")
                  ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    public function map($row): array
    {
        $this->rowNumber++;
        $tanda = $row->tanda_terima; // bisa null
        return [
            $this->rowNumber,
            optional($row->user)->name,
            $row->tanggal,
            $row->nama,
            $row->nama_instansi,
            $row->perihal,
            optional($row->klasifikasi_layanan)->nama_klasifikasi,
            $row->deskripsi_layanan,
            $row->deskripsi_pengaduan,
            optional($row->tim_kerja)->nama_tim,
            $row->bukti_tindaklanjut,
            $row->dokumen,
            optional($tanda)->nama_berkas,
            optional($tanda)->jumlah_berkas,
            optional($tanda)->kelengkapan,
            optional($tanda)->kekurangan,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'P'; // 16 columns A-P
                $highestRow = $sheet->getHighestRow();
                $headerRange = 'A1:' . $lastColumn . '1';
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [ 'bold' => true, 'color' => ['rgb' => 'FFFFFF'] ],
                    'fill' => [ 'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '4472C4'] ],
                    'alignment' => [ 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true ]
                ]);
                $sheet->getRowDimension(1)->setRowHeight(24);
                if ($highestRow > 1) {
                    $sheet->getStyle('A2:A' . $highestRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                }
            }
        ];
    }
}
