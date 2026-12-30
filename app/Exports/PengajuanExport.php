<?php

namespace App\Exports;

use App\Models\PengajuanAudiensi;
use Illuminate\Support\LazyCollection;

class PengajuanExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Pengusul' => ['width' => 25],
            'Tanggal' => ['width' => 20],
            'Perihal' => ['width' => 40, 'wrap' => true],
            'Deskripsi' => ['width' => 50, 'wrap' => true],
            'Pelaksanaan' => ['width' => 18],
            'Tempat Pertemuan' => ['width' => 30],
            'Link Meeting' => ['width' => 40],
            'Catatan' => ['width' => 40, 'wrap' => true],
        ];
    }

    /** Hanya pengajuan yang belum disetujui */
    public function collection(): LazyCollection
    {
        $query = PengajuanAudiensi::with('user:id,name')->where('status', '!=', 'approved');

        if (! $this->filterIds($query) && ! empty($this->filters['query'])) {
            $query->whereAny(['perihal', 'deskripsi'], 'like', "%{$this->filters['query']}%");
        }

        return $this->stream($query);
    }

    protected function map($row): array
    {
        return [
            $this->rowNumber,
            $row->user->name ?? '-',
            $row->tanggal,
            $row->perihal,
            $row->deskripsi,
            $row->pelaksanaan,
            $row->tempat_pertemuan ?? '-',
            $row->link_meeting ?? '-',
            $row->catatan ?? '-',
        ];
    }
}
