<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Illuminate\Support\LazyCollection;

class PengaduanExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Kategori Layanan Informasi' => ['width' => 25],
            'Nama Pegawai' => ['width' => 25],
            'Platform' => ['width' => 18],
            'Identitas Pelapor' => ['width' => 28],
            'Nomor Agenda' => ['width' => 20],
            'Asal' => ['width' => 32],
            'Kategori Tamu' => ['width' => 20],
            'Klasifikasi Layanan' => ['width' => 40, 'wrap' => true],
            'Tanggal Layanan Informasi' => ['width' => 18],
            'PIC Tim Kerja' => ['width' => 30, 'wrap' => true],
            'Status Layanan Informasi' => ['width' => 20],
            'Deskripsi Layanan Informasi' => ['width' => 50, 'wrap' => true],
            'Tanggal Penyelesaian Layanan Informasi' => ['width' => 22],
            'Status Tindak Lanjut' => ['width' => 20],
            'Tanggal Tindak Lanjut' => ['width' => 18],
            'Deskripsi Tindak Lanjut' => ['width' => 50, 'wrap' => true],
            'File Penyelesaian Layanan Informasi' => ['width' => 35, 'wrap' => true],
        ];
    }

    public function collection(): LazyCollection
    {
        $query = Pengaduan::with([
            'platform_pengaduan', 'kategori_tamu', 'klasifikasi_layanan', 'status_pengaduan',
            'status_tindak_lanjut', 'tim_kerja', 'file_penyelesaian', 'user:id,name',
        ]);

        if (! $this->filterIds($query)) {
            $tahun = $this->filters['filter_col_3'] ?? $this->filters['column_3'] ?? null;
            $query->whereYear('tanggal_pengaduan', is_numeric($tahun) && (int) $tahun > 0 ? $tahun : now()->year);

            foreach (['platformid', 'statuspengaduanid', 'statustindaklanjutid'] as $kolom) {
                if (! empty($this->filters[$kolom])) {
                    $query->where($kolom, $this->filters[$kolom]);
                }
            }

            if (! empty($this->filters['query'])) {
                $search = "%{$this->filters['query']}%";
                $query->where(fn ($q) => $q
                    ->whereAny(['identitas_pelapor', 'nama_instansi', 'deskripsi_pengaduan', 'kategori_layanan_informasi'], 'like', $search)
                    ->orWhereHas('klasifikasi_layanan', fn ($k) => $k->where('nama_klasifikasi', 'like', $search)));
            }
        }

        return $this->stream($query);
    }

    protected function map($row): array
    {
        return [
            $this->rowNumber,
            $row->kategori_layanan_informasi,
            $row->user?->name,
            $row->platform_pengaduan?->nama_platform,
            $row->identitas_pelapor,
            $row->nomor_agenda,
            $row->nama_instansi,
            $row->kategori_tamu?->nama_kategori,
            $row->klasifikasi_layanan->pluck('nama_klasifikasi')->implode(', '),
            $this->formatDate($row->tanggal_pengaduan),
            $row->tim_kerja->pluck('nama_tim')->implode(', '),
            $row->status_pengaduan?->nama_status_pengaduan,
            $row->deskripsi_pengaduan,
            $this->formatDate($row->tanggal_penyelesaian_pengaduan),
            $row->status_tindak_lanjut?->nama_status_tindaklanjut,
            $this->formatDate($row->tanggal_tindaklanjut),
            $row->deskripsi_tindaklanjut,
            $row->file_penyelesaian->pluck('nama_file')->implode(', '),
        ];
    }
}
