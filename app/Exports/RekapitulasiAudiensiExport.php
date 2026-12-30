<?php

namespace App\Exports;

use App\Models\RekapitulasiAudiensi;
use Illuminate\Support\LazyCollection;

class RekapitulasiAudiensiExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Nama Sekretaris' => ['width' => 25],
            'Nama Tamu' => ['width' => 30],
            'Asal Tamu' => ['width' => 35],
            'Kontak' => ['width' => 20],
            'Tanggal Audiensi' => ['width' => 17],
            'Perihal' => ['width' => 50, 'wrap' => true],
            'Catatan' => ['width' => 50, 'wrap' => true],
        ];
    }

    public function collection(): LazyCollection
    {
        $query = RekapitulasiAudiensi::with('user:id,name');

        if (! $this->filterIds($query) && ! empty($this->filters['query'])) {
            $query->whereAny(['nama_tamu', 'asal_tamu', 'perihal', 'catatan'], 'like', "%{$this->filters['query']}%");
        }

        return $this->stream($query);
    }

    protected function map($row): array
    {
        return [
            $this->rowNumber,
            $row->user?->name,
            $row->nama_tamu,
            $row->asal_tamu,
            $row->kontak,
            $this->formatDate($row->tanggal_audiensi),
            $row->perihal,
            $row->catatan,
        ];
    }
}
