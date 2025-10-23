<?php

namespace App\Exports;

use App\Models\LayananULT;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use Illuminate\Contracts\Auth\Authenticatable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class layananULTExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping
{
    protected Authenticatable $user;

    protected array $filters;

    protected int $rowNumber = 0;

    protected array $statusPengaduanMap = [];

    protected array $statusTindakMap = [];

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();

        // Cache nama status sesuai kolom sebenarnya
        $this->statusPengaduanMap = StatusPengaduan::query()->pluck('nama_status_pengaduan', 'id')->all() ?? [];
        $this->statusTindakMap = StatusTindakLanjut::query()->pluck('nama_status_tindaklanjut', 'id')->all() ?? [];
    }

    public function headings(): array
    {
        return [
            'No',
            'Pegawai',
            'Jenis Layanan',
            'Kategori Tamu',
            'Klasifikasi Layanan',
            'Tim Kerja',
            'Tanggal',
            'Nama Tamu',
            'Asal Tamu',
            'Deskripsi Layanan',
            'Status Pengaduan',
            'Tanggal Penyelesaian Pengaduan',
            'Deskripsi Pengaduan',
            'Status Tindak Lanjut',
            'Deskripsi Tindak Lanjut',
            'File Penyelesaian Pengaduan',
            'Ajukan Berkas',
            'Nama Berkas',
            'Jumlah Berkas',
            'Lampiran',
            'Kelengkapan',
            'Kekurangan Berkas',
            'Status Penerimaan Berkas',
            'Tanggal Berkas Diterima',
        ];
    }

    public function collection()
    {
        $query = LayananULT::with(['klasifikasi_layanan', 'tim_kerja', 'tanda_terima', 'user', 'jenis_layanan', 'kategori_tamu', 'file_penyelesaian_list'])
            ->orderByDesc('created_at');

        $roleId = $this->user->roles->id ?? null;
        if (! in_array($roleId, [1, 5, 7])) {
            $query->where('userid', $this->user->id);
        }

        // Filter by jenis layanan
        if (! empty($this->filters['jenislayananid'])) {
            $query->where('jenislayananid', $this->filters['jenislayananid']);
        }

        // Search query
        if (! empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('asal', 'like', "%{$search}%")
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

        // Format tanggal - gunakan field yang benar
        $tanggal = $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') : null;
        $statusPengaduan = $row->statuspengaduanid ? ($this->statusPengaduanMap[$row->statuspengaduanid] ?? null) : null;
        $statusTindak = $row->statustindaklanjutid ? ($this->statusTindakMap[$row->statustindaklanjutid] ?? null) : null;
        $tglPenyelesaian = $row->tanggal_penyelesaian_pengaduan ? \Carbon\Carbon::parse($row->tanggal_penyelesaian_pengaduan)->format('d-m-Y') : null;

        // Handle many-to-many relationships
        $klasifikasiNames = $row->klasifikasi_layanan->pluck('nama_klasifikasi')->implode(', ');
        $timKerjaNames = $row->tim_kerja->pluck('nama_tim')->implode(', ');

        // File penyelesaian dari relasi yang benar
        $filePenyelesaian = $row->file_penyelesaian_list ? $row->file_penyelesaian_list->pluck('nama_file') : collect();

        return [
            // 1 No
            $this->rowNumber,
            // 2 Pegawai
            optional($row->user)->name,
            // 3 Jenis Layanan
            optional($row->jenis_layanan)->nama_layanan,
            // 4 Kategori Tamu
            optional($row->kategori_tamu)->nama_kategori,
            // 5 Klasifikasi Layanan (many-to-many)
            $klasifikasiNames,
            // 6 Tim Kerja (many-to-many)
            $timKerjaNames,
            // 7 Tanggal
            $tanggal,
            // 8 Nama
            $row->nama,
            // 9 Asal
            $row->asal,
            // 10 Deskripsi Layanan
            $row->deskripsi_layanan,
            // 11 Status Pengaduan
            $statusPengaduan,
            // 12 Tanggal Penyelesaian Pengaduan
            $tglPenyelesaian,
            // 13 Deskripsi Pengaduan
            $row->deskripsi_pengaduan,
            // 14 Status Tindak Lanjut
            $statusTindak,
            // 15 Deskripsi Tindak Lanjut
            $row->deskripsi_tindaklanjut,
            // 16 File Bukti Penyelesaian Pengaduan
            $filePenyelesaian->implode(', '),
            // 19 Ajukan Berkas
            $row->dokumen,
            // 20 Nama Berkas - dari layanan_ult langsung
            optional($tanda)->nama_berkas,
            // 21 Jumlah Berkas - dari layanan_ult langsung
            optional($tanda)->jumlah_berkas,
            // 22 Kelengkapan - dari layanan_ult langsung
            optional($tanda)->lampiran,
            optional($tanda)->kelengkapan,
            // 23 Kekurangan Berkas - dari layanan_ult langsung
            optional($tanda)->kekurangan,
            // 24 Status Penerimaan Berkas - dari layanan_ult langsung
            optional($tanda)->status_penerimaan_berkas,
            // 25 Tanggal Berkas Diterima - dari layanan_ult langsung
            optional($tanda)->tanggal_berkas_diterima,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'V'; // 25 columns A-Y
                $highestRow = $sheet->getHighestRow();
                $headerRange = 'A1:'.$lastColumn.'1';
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '4472C4']],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(24);
                if ($highestRow > 1) {
                    $sheet->getStyle('A2:A'.$highestRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                }
            },
        ];
    }
}
