<?php

namespace App\Exports;

use App\Models\LayananULT;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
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
    protected array $statusPengaduanMap = [];
    protected array $statusTindakMap = [];

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = collect($filters)
            ->map(fn($v)=> is_string($v)? trim($v): $v)
            ->reject(fn($v)=> $v === null || $v === '')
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
            'Tanggal Masuk',
            'Nama',
            'Nama Instansi',
            'Deskripsi Layanan',
            'Status Pengaduan',
            'Tanggal Pengaduan',
            'Tanggal Penyelesaian Pengaduan',
            'Deskripsi Pengaduan',
            'Deskripsi Penyelesaian Pengaduan',
            'Status Tindak Lanjut',
            'Tanggal Tindak Lanjut',
            'Deskripsi Tindak Lanjut',
            'Bukti Dokumen',
            'Daftar Nama File Bukti',
            'Ajukan Berkas',
            'Nama Berkas',
            'Jumlah Berkas',
            'Kelengkapan',
            'Kekurangan Berkas'
        ];
    }

    public function collection()
    {
        $query = LayananULT::with(['klasifikasi_layanan','tim_kerja','tanda_terima','user','jenis_layanan','kategori_tamu','bukti_tindaklanjut'])
            ->orderByDesc('created_at');

        $roleId = $this->user->roles->id ?? null;
        if (!in_array($roleId, [1, 4, 5, 7])) {
            $query->where('userid', $this->user->id);
        }

        if (!empty($this->filters['klasifikasi'])) {
            $query->where('klasifikasilayananid', $this->filters['klasifikasi']);
        }
        if (!empty($this->filters['jenislayananid'])) {
            $query->where('jenislayananid', $this->filters['jenislayananid']);
        }
        if (!empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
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
        $statusPengaduan = $row->statuspengaduanid ? ($this->statusPengaduanMap[$row->statuspengaduanid] ?? null) : null;
        $statusTindak = $row->statustindaklanjutid ? ($this->statusTindakMap[$row->statustindaklanjutid] ?? null) : null;
        
        // Format tanggal
        $tglPengaduan = $row->tanggal_pengaduan ? \Carbon\Carbon::parse($row->tanggal_pengaduan)->format('Y-m-d') : null;
        $tglPenyelesaian = $row->tanggal_penyelesaian_pengaduan ? \Carbon\Carbon::parse($row->tanggal_penyelesaian_pengaduan)->format('Y-m-d') : null;
        $tglTindakLanjut = $row->tanggal_tindaklanjut ? \Carbon\Carbon::parse($row->tanggal_tindaklanjut)->format('Y-m-d') : null;
        
        // Bukti tindak lanjut files
        $files = $row->bukti_tindaklanjut ? $row->bukti_tindaklanjut->pluck('file_name') : collect();
        $buktiFlag = $files->isNotEmpty() ? 'ADA' : 'TIDAK';

        return [
            // 1 No
            $this->rowNumber,
            // 2 Pegawai
            optional($row->user)->name,
            // 3 Jenis Layanan
            optional($row->jenis_layanan)->nama_layanan,
            // 4 Kategori Tamu
            optional($row->kategori_tamu)->nama_kategori,
            // 5 Klasifikasi Layanan
            optional($row->klasifikasi_layanan)->nama_klasifikasi,
            // 6 Tim Kerja
            optional($row->tim_kerja)->nama_tim,
            // 7 Tanggal Masuk
            $row->tanggal_masuk,
            // 8 Nama
            $row->nama,
            // 9 Nama Instansi
            $row->nama_instansi,
            // 10 Deskripsi Layanan
            $row->deskripsi_layanan,
            // 11 Status Pengaduan
            $statusPengaduan,
            // 12 Tanggal Pengaduan
            $tglPengaduan,
            // 13 Tanggal Penyelesaian Pengaduan
            $tglPenyelesaian,
            // 14 Deskripsi Pengaduan
            $row->deskripsi_pengaduan,
            // 15 Deskripsi Penyelesaian Pengaduan
            $row->deskripsi_penyelesaian_pengaduan,
            // 16 Status Tindak Lanjut
            $statusTindak,
            // 17 Tanggal Tindak Lanjut
            $tglTindakLanjut,
            // 18 Deskripsi Tindak Lanjut
            $row->deskripsi_tindaklanjut,
            // 19 Bukti Dokumen
            $buktiFlag,
            // 20 Daftar Nama File Bukti
            $files->implode(', '),
            // 21 Ajukan Berkas
            $row->dokumen,
            // 22 Nama Berkas
            optional($tanda)->nama_berkas,
            // 23 Jumlah Berkas
            optional($tanda)->jumlah_berkas,
            // 24 Kelengkapan
            optional($tanda)->kelengkapan,
            // 25 Kekurangan Berkas
            optional($tanda)->kekurangan,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'Y'; // 25 columns A-Y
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
