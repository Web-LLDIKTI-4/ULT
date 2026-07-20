<?php

namespace App\Exports;

use App\Models\Pengaduan;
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

class PengaduanExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping
{
    protected Authenticatable $user;
    protected array $filters;
    protected int $rowNumber = 0; // counter for numbering

    /**
     * Force potentially dangerous formula-like user text to be treated as plain text in Excel.
     */
    private function asPlainExcelText($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string) $value);

        if ($text === '') {
            return '';
        }

        // Jika diawali karakter formula Excel
        if (in_array($text[0], ['=', '+', '-', '@'], true)) {
            return "'{$text}";
        }

        // Jika hanya angka dan panjang > 8 digit (misal nomor telepon)
        if (preg_match('/^\d{9,}$/', $text)) {
            return "'{$text}";
        }

        return $text;
    }

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        // Hilangkan filter kosong sehingga jika user tidak memilih filter apapun -> export semua (sesuai role)
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();

        // Debug logging
        \Log::info('PengaduanExport initialized', [
            'original_filters' => $filters,
            'processed_filters' => $this->filters,
            'user_id' => $user->id,
            'user_role' => $user->roles->id ?? null,
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Pengaduan::with([
            'platform_pengaduan',
            'kategori_tamu',
            'klasifikasi_layanan',
            'status_pengaduan',
            'status_tindak_lanjut',
            'tim_kerja',
            'file_penyelesaian',
            'user',
        ])->orderByDesc('created_at');

        // Role restriction (role id 1 / 5 = admin level, others only own data)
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
            // Include dynamic column filters
            $selectedYear = $this->filters['filter_col_3'] ?? ($this->filters['column_3'] ?? now()->year);
            if (! is_numeric($selectedYear) || (int)$selectedYear <= 0) {
                $selectedYear = now()->year;
            }
            $query->whereYear('tanggal_pengaduan', $selectedYear);

            // Apply individual filters
            if (! empty($this->filters['platformid'])) {
                $query->where('platformid', $this->filters['platformid']);
            }
            if (! empty($this->filters['statuspengaduanid'])) {
                $query->where('statuspengaduanid', $this->filters['statuspengaduanid']);
            }
            if (! empty($this->filters['statustindaklanjutid'])) {
                $query->where('statustindaklanjutid', $this->filters['statustindaklanjutid']);
            }
            if (! empty($this->filters['query'])) {
                $search = $this->filters['query'];
                $query->where(function ($q) use ($search) {
                    $q->where('identitas_pelapor', 'like', "%{$search}%")
                        ->orWhere('nama_instansi', 'like', "%{$search}%")
                        ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%")
                        ->orWhere('kategori_layanan_informasi', 'like', "%{$search}%")
                        ->orWhereHas('klasifikasi_layanan', function ($sub) use ($search) {
                            $sub->where('nama_klasifikasi', 'like', "%{$search}%");
                        });
                });
            }
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kategori Layanan Informasi',
            'Nama Pegawai',
            'Platform',
            'Identitas Pelapor',
            'Nomor Agenda',
            'Asal',
            'Kategori Tamu',
            'Klasifikasi Layanan',
            'Tanggal Layanan Informasi',
            'PIC Tim Kerja',
            'Status Layanan Informasi',
            'Deskripsi Layanan Informasi',
            'Tanggal Penyelesaian Layanan Informasi',
            'Status Tindak Lanjut',
            'Tanggal Tindak Lanjut',
            'Deskripsi Tindak Lanjut',
            'File Penyelesaian Layanan Informasi',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;
        $tglPengaduan = $row->tanggal_pengaduan ? $row->tanggal_pengaduan->format('d-m-Y') : null;
        $tglPenyelesaian = $row->tanggal_penyelesaian_pengaduan ? $row->tanggal_penyelesaian_pengaduan->format('d-m-Y') : null;
        $tglTL = $row->tanggal_tindaklanjut ? $row->tanggal_tindaklanjut->format('d-m-Y') : null;

        // Handle multiple klasifikasi layanan
        $klasifikasiLayanan = $row->klasifikasi_layanan
            ? $row->klasifikasi_layanan->pluck('nama_klasifikasi')->implode(', ')
            : '';

        // Handle multiple PIC tim kerja
        $picTimKerja = $row->tim_kerja
            ? $row->tim_kerja->pluck('nama_tim')->implode(', ')
            : '';

        // Handle file penyelesaian pengaduan
        $filePenyelesaian = $row->file_penyelesaian
            ? $row->file_penyelesaian->pluck('nama_file')->implode(', ')
            : '';

        return [
            $this->rowNumber,
            $this->asPlainExcelText($row->kategori_layanan_informasi),
            $this->asPlainExcelText(optional($row->user)->name),
            $this->asPlainExcelText(optional($row->platform_pengaduan)->nama_platform),
            $this->asPlainExcelText($row->identitas_pelapor),
            $this->asPlainExcelText($row->nomor_agenda),
            $this->asPlainExcelText($row->nama_instansi),
            $this->asPlainExcelText(optional($row->kategori_tamu)->nama_kategori),
            $this->asPlainExcelText($klasifikasiLayanan),
            $tglPengaduan,
            $this->asPlainExcelText($picTimKerja),
            $this->asPlainExcelText(optional($row->status_pengaduan)->nama_status_pengaduan),
            $this->asPlainExcelText($row->deskripsi_pengaduan),
            $tglPenyelesaian,
            $this->asPlainExcelText(optional($row->status_tindak_lanjut)->nama_status_tindaklanjut),
            $tglTL,
            $this->asPlainExcelText($row->deskripsi_tindaklanjut),
            $this->asPlainExcelText($filePenyelesaian),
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
                $lastColumn = 'Q'; // 17 kolom A-Q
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
                    $sheet->getStyle("L2:L{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                    $sheet->getStyle("P2:Q{$highestRow}")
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
