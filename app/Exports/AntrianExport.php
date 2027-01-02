<?php

namespace App\Exports;

use App\Models\Queue;
use Illuminate\Support\LazyCollection;

class AntrianExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Nomor Antrian' => ['width' => 18],
            'Waktu Dipanggil' => ['width' => 22],
            'Waktu Selesai' => ['width' => 22],
            'Waktu Cetak Antrian' => ['width' => 22],
            'Status' => ['width' => 20],
        ];
    }

    public function collection(): LazyCollection
    {
        return $this->stream(Queue::sumber()->tampilan($this->filters));
    }

    protected function map($row): array
    {
        return [
            $this->rowNumber,
            $row->number,
            $this->formatDate($row->called_at, 'd-m-Y H:i'),
            $this->formatDate($row->finished_at, 'd-m-Y H:i'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
            Queue::STATUS[$row->status] ?? '-',
        ];
    }
}
