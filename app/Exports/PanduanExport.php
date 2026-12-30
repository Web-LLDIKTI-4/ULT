<?php

namespace App\Exports;

use App\Models\Panduan;
use Illuminate\Support\LazyCollection;

class PanduanExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Judul' => ['width' => 45],
            'Deskripsi' => ['width' => 80, 'wrap' => true],
        ];
    }

    public function collection(): LazyCollection
    {
        return $this->stream(Panduan::query());
    }

    protected function map($row): array
    {
        return [$this->rowNumber, $row->judul, $row->deskripsi];
    }
}
