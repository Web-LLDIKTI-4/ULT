<?php

namespace App\Exports;

use App\Models\LayananULT;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use Illuminate\Support\LazyCollection;

class layananULTExport extends StreamedExport
{
    protected array $statusPengaduanMap = [];

    protected array $statusTindakMap = [];

    public function __construct(array $filters = [])
    {
        parent::__construct($filters);

        // Cache nama status sesuai kolom sebenarnya
        $this->statusPengaduanMap = StatusPengaduan::query()->pluck('nama_status_pengaduan', 'id')->all() ?? [];
        $this->statusTindakMap = StatusTindakLanjut::query()->pluck('nama_status_tindaklanjut', 'id')->all() ?? [];
    }

    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Pegawai' => ['width' => 25],
            'Jenis Layanan' => ['width' => 22],
            'Kategori Tamu' => ['width' => 20],
            'Klasifikasi Layanan' => ['width' => 40, 'wrap' => true],
            'PIC Tim Kerja' => ['width' => 30, 'wrap' => true],
            'Tanggal' => ['width' => 13],
            'Nama Tamu' => ['width' => 28],
            'Asal Tamu' => ['width' => 35],
            'Deskripsi Layanan' => ['width' => 50, 'wrap' => true],
            'Status Layanan Informasi' => ['width' => 20],
            'Tanggal Penyelesaian Layanan Informasi' => ['width' => 22],
            'Deskripsi Layanan Informasi' => ['width' => 50, 'wrap' => true],
            'File Penyelesaian Layanan Informasi' => ['width' => 35, 'wrap' => true],
            'Status Tindak Lanjut' => ['width' => 20],
            'Deskripsi Tindak Lanjut' => ['width' => 50, 'wrap' => true],
            'Ajukan Berkas' => ['width' => 12],
            'Nama Berkas' => ['width' => 30],
            'Jumlah Berkas' => ['width' => 12],
            'Lampiran' => ['width' => 25],
            'Kelengkapan' => ['width' => 18],
            'Kekurangan Berkas' => ['width' => 35, 'wrap' => true],
            'Status Penerimaan Berkas' => ['width' => 20],
            'Tanggal Berkas Diterima' => ['width' => 18],
            'Kode PT' => ['width' => 12],
        ];
    }

    /** Data dibaca bertahap; kolom tanda tangan (base64) sengaja tidak diambil */
    public function collection(): LazyCollection
    {
        $query = LayananULT::query()
            ->select([
                'id', 'userid', 'jenislayananid', 'kategoritamuid', 'statuspengaduanid', 'statustindaklanjutid',
                'tanggal', 'nama', 'asal', 'kode_pt', 'dokumen', 'deskripsi_layanan', 'deskripsi_pengaduan',
                'tanggal_penyelesaian_pengaduan', 'deskripsi_tindaklanjut', 'status_penerimaan_berkas', 'tanggal_diterima',
            ])
            ->with(['klasifikasi_layanan', 'standar_pelayanan', 'tim_kerja', 'tanda_terima', 'user:id,name', 'jenis_layanan', 'kategori_tamu', 'file_penyelesaian_list']);

        // Filter berdasarkan IDs jika ada (data yang visible di tabel setelah filter)
        if (! $this->filterIds($query)) {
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
                        ->orWhere(fn ($qq) => $qq->cariKlasifikasi($search))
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

        return $this->stream($query);
    }

    protected function map($row): array
    {
        $tanda = $row->tanda_terima; // bisa null

        // Format tanggal - gunakan field yang benar
        $tanggal = $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') : null;
        $statusPengaduan = $row->statuspengaduanid ? ($this->statusPengaduanMap[$row->statuspengaduanid] ?? null) : null;
        $statusTindak = $row->statustindaklanjutid ? ($this->statusTindakMap[$row->statustindaklanjutid] ?? null) : null;
        $tglPenyelesaian = $row->tanggal_penyelesaian_pengaduan ? \Carbon\Carbon::parse($row->tanggal_penyelesaian_pengaduan)->format('d-m-Y') : null;
        $tglDiterima = $row->tanggal_diterima ? \Carbon\Carbon::parse($row->tanggal_diterima)->format('d-m-Y') : null;

        // Handle many-to-many relationships
        $klasifikasiNames = $row->klasifikasi_label;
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
            // 26 Kode PT (asal tamu internal)
            $row->kode_pt,
        ];
    }
}
