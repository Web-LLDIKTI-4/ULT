<?php

namespace App\Exports;

use App\Models\JadwalKegiatanPimpinan;
use Illuminate\Support\LazyCollection;

class JadwalKegiatanPimpinanExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Nama Kegiatan' => ['width' => 45],
            'Tanggal Mulai Acara' => ['width' => 20],
            'Jam Mulai Acara' => ['width' => 16, 'center' => true],
            'Tanggal Selesai Acara' => ['width' => 20],
            'Jam Selesai Acara' => ['width' => 16, 'center' => true],
            'Tempat Kegiatan' => ['width' => 40],
            'Keterangan' => ['width' => 50, 'wrap' => true],
        ];
    }

    public function collection(): LazyCollection
    {
        $query = JadwalKegiatanPimpinan::query();

        if (! $this->filterIds($query) && ! empty($this->filters['query'])) {
            $query->whereAny(['nama_kegiatan', 'tempat_kegiatan', 'keterangan'], 'like', "%{$this->filters['query']}%");
        }

        return $this->stream($query, 'tanggal_mulai_acara');
    }

    protected function map($row): array
    {
        return [
            $this->rowNumber,
            $row->nama_kegiatan,
            $this->formatDate($row->tanggal_mulai_acara),
            $this->formatDate($row->tanggal_mulai_acara, 'H:i'),
            $this->formatDate($row->tanggal_selesai_acara),
            $this->formatDate($row->tanggal_selesai_acara, 'H:i'),
            $row->tempat_kegiatan,
            $row->keterangan,
        ];
    }
}
