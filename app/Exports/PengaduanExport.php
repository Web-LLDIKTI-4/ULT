<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Illuminate\Contracts\Auth\Authenticatable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PengaduanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    protected Authenticatable $user;
    protected array $filters;
    protected int $rowNumber = 0; // counter for numbering

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        // Hilangkan filter kosong sehingga jika user tidak memilih filter apapun -> export semua (sesuai role)
        $this->filters = collect($filters)
            ->map(fn($v)=> is_string($v) ? trim($v) : $v)
            ->reject(fn($v)=> $v === null || $v === '')
            ->toArray();
            
        // Debug logging
        \Log::info('PengaduanExport initialized', [
            'original_filters' => $filters,
            'processed_filters' => $this->filters,
            'user_id' => $user->id,
            'user_role' => $user->roles->id ?? null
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
            'bukti_tindaklanjut',
            'file_penyelesaian', // tambahkan relasi file penyelesaian
            'user' // load user untuk nama pegawai
        ])->orderByDesc('created_at');

        // Role restriction (role id 1 / 5 = admin level, others only own data)
        $roleId = $this->user->roles->id ?? null;
        if (!in_array($roleId, [1, 5, 7])) {
            $query->where('userid', $this->user->id);
        }

        // Apply filters
        if (!empty($this->filters['platformid'])) {
            $query->where('platformid', $this->filters['platformid']);
        }
        if (!empty($this->filters['statuspengaduanid'])) {
            $query->where('statuspengaduanid', $this->filters['statuspengaduanid']);
        }
        if (!empty($this->filters['statustindaklanjutid'])) {
            $query->where('statustindaklanjutid', $this->filters['statustindaklanjutid']);
        }
        if (!empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function($q) use ($search) {
                $q->where('identitas_pelapor', 'like', "%{$search}%")
                  ->orWhere('nama_instansi', 'like', "%{$search}%")
                  ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pegawai',
            'Platform',
            'Identitas Pelapor',
            'Nomor Agenda',
            'Asal',
            'Kategori Tamu',
            'Klasifikasi Layanan',
            'Tanggal Pengaduan',
            'PIC Tim Kerja',
            'Status Pengaduan',
            'Deskripsi Pengaduan',
            'Tanggal Penyelesaian Pengaduan',
            'Status Tindak Lanjut',
            'Tanggal Tindak Lanjut',
            'Deskripsi Tindak Lanjut',
            'Bukti Dokumen Tindak Lanjut',
            'Daftar Nama File Tindak Lanjut',
            'Daftar Nama File Penyelesaian Pengaduan',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++; // increment counter for each row
        $tglPengaduan = $row->tanggal_pengaduan ? $row->tanggal_pengaduan->format('Y-m-d') : null;
        $tglPenyelesaian = $row->tanggal_penyelesaian_pengaduan ? $row->tanggal_penyelesaian_pengaduan->format('Y-m-d') : null;
        $tglTL = $row->tanggal_tindaklanjut ? $row->tanggal_tindaklanjut->format('Y-m-d') : null;
        $files = $row->bukti_tindaklanjut ? $row->bukti_tindaklanjut->pluck('file_name') : collect();
        
        // Handle multiple klasifikasi layanan (separated by comma)
        $klasifikasiLayanan = $row->klasifikasi_layanan 
            ? $row->klasifikasi_layanan->pluck('nama_klasifikasi')->implode(', ')
            : '';
            
        // Handle multiple PIC tim kerja (separated by comma)
        $picTimKerja = $row->tim_kerja 
            ? $row->tim_kerja->pluck('nama_tim')->implode(', ')
            : '';
        
        // Handle file penyelesaian pengaduan
        $filePenyelesaian = $row->file_penyelesaian 
            ? $row->file_penyelesaian->pluck('nama_file')->implode(', ')
            : '';
        
        return [
            $this->rowNumber,
            optional($row->user)->name,
            optional($row->platform_pengaduan)->nama_platform,
            $row->identitas_pelapor,
            $row->nomor_agenda,
            $row->nama_instansi, // Asal
            optional($row->kategori_tamu)->nama_kategori,
            $klasifikasiLayanan,
            $tglPengaduan,
            $picTimKerja,
            optional($row->status_pengaduan)->nama_status_pengaduan,
            $row->deskripsi_pengaduan,
            $tglPenyelesaian,
            optional($row->status_tindak_lanjut)->nama_status_tindaklanjut,
            $tglTL,
            $row->deskripsi_tindaklanjut,
            $row->bukti_dokumen_tindaklanjut,
            $files->implode(', '),
            $filePenyelesaian
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'S'; // 19 kolom A-S
                $highestRow = $sheet->getHighestRow();

                // Style header: bold + background color + center
                $headerRange = 'A1:' . $lastColumn . '1';
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['rgb' => '4472C4'], // biru
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);
                // Tinggi baris header sedikit lebih besar
                $sheet->getRowDimension(1)->setRowHeight(24);

                // Center kolom No (kolom A) untuk semua baris data
                if ($highestRow > 1) {
                    $sheet->getStyle('A2:A' . $highestRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                }
            }
        ];
    }
}
