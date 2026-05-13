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
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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
            'PIC Tim Kerja',
            'Tanggal',
            'Nama Tamu',
            'Asal Tamu',
            'Deskripsi Layanan',
            'Status Layanan Informasi',
            'Tanggal Penyelesaian Layanan Informasi',
            'Deskripsi Layanan Informasi',
            'File Penyelesaian Layanan Informasi',
            'Status Tindak Lanjut',
            'Deskripsi Tindak Lanjut',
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

        // Filter berdasarkan IDs jika ada (data yang visible di tabel setelah filter)
        if (! empty($this->filters['ids'])) {
            $ids = is_string($this->filters['ids'])
                ? explode(',', $this->filters['ids'])
                : $this->filters['ids'];
            $query->whereIn('id', $ids);
        } else {
            // Jika tidak ada filter IDs, gunakan filter individual

            // Filter by tahun (dropdown Periode)
            if (! empty($this->filters['tahun']) && is_numeric($this->filters['tahun'])) {
                $query->whereYear('tanggal', (int) $this->filters['tahun']);
            }

            // Filter by jenis layanan
            if (! empty($this->filters['jenislayananid'])) {
                $query->where('jenislayananid', $this->filters['jenislayananid']);
            }

            // Filter by klasifikasi layanan (many-to-many relationship)
            if (! empty($this->filters['klasifikasilayananid'])) {
                $query->whereHas('klasifikasi_layanan', function ($q) {
                    $q->where('klasifikasi_layanan.id', $this->filters['klasifikasilayananid']);
                });
            }

            // Search filter (global search dari datatable, key bisa "query" atau "search")
            $search = $this->filters['query'] ?? $this->filters['search'] ?? null;
            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('asal', 'like', "%{$search}%")
                        ->orWhere('deskripsi_layanan', 'like', "%{$search}%")
                        ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%")
                        ->orWhereHas('jenis_layanan', function ($qq) use ($search) {
                            $qq->where('nama_layanan', 'like', "%{$search}%");
                        })
                        ->orWhereHas('klasifikasi_layanan', function ($qq) use ($search) {
                            $qq->where('nama_klasifikasi', 'like', "%{$search}%");
                        })
                        ->orWhereHas('tanda_terima', function ($qq) use ($search) {
                            $qq->where('nama_berkas', 'like', "%{$search}%");
                        });
                });
            }

            // Date range filter
            if (! empty($this->filters['range'])) {
                $dates = explode(' to ', $this->filters['range']);
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::parse($dates[0])->startOfDay();
                    $endDate = \Carbon\Carbon::parse($dates[1])->endOfDay();
                    $query->whereBetween('tanggal', [$startDate, $endDate]);
                } elseif (count($dates) === 1) {
                    $date = \Carbon\Carbon::parse($dates[0]);
                    $query->whereDate('tanggal', $date);
                }
            }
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
        $tglDiterima = $row->tanggal_diterima ? \Carbon\Carbon::parse($row->tanggal_diterima)->format('d-m-Y') : null;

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
            // 16 File Bukti Penyelesaian Pengaduan
            $filePenyelesaian->implode(', '),
            $statusTindak,
            // 15 Deskripsi Tindak Lanjut
            $row->deskripsi_tindaklanjut,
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
            optional($row)->status_penerimaan_berkas,
            // 25 Tanggal Berkas Diterima - dari layanan_ult langsung
            $tglDiterima,
        ];
    }

    /**
     * Register events for additional worksheet formatting
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'X'; // 24 kolom A-X
                $highestRow = $sheet->getHighestRow();
                $headerRange = 'A1:'.$lastColumn.'1';
                $dataRange = "A1:{$lastColumn}{$highestRow}";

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
                    $sheet->getStyle("J2:J{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("M2:N{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("P2:P{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("V2:V{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);

                    // Vertical center alignment for all data
                    $sheet->getStyle("A2:{$lastColumn}{$highestRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                // Freeze first row (header)
                $sheet->freezePane('A2');
            },
        ];
    }
}
