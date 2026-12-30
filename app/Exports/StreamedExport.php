<?php

namespace App\Exports;

use App\Services\XlsxStreamWriter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\LazyCollection;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Dasar semua export: data dibaca bertahap dan ditulis langsung ke disk agar hemat memori */
abstract class StreamedExport
{
    private const CHUNK_SIZE = 500;

    protected array $filters;

    protected int $rowNumber = 0;

    public function __construct(array $filters = [])
    {
        // Filter kosong dibuang; tanpa filter berarti export semua
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();
    }

    /** Judul kolom beserta lebar dan perataannya */
    abstract protected function columns(): array;

    abstract public function collection(): LazyCollection;

    /** Isi satu baris; nomor urut tersedia di $this->rowNumber */
    abstract protected function map($row): array;

    public function download(string $filename): BinaryFileResponse
    {
        return response()->download($this->toFile(), $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    /** Buat file XLSX sementara; pemanggil wajib menghapusnya */
    public function toFile(): string
    {
        $this->rowNumber = 0;

        return (new XlsxStreamWriter)->write($this->columns(), $this->collection()->map(function ($row) {
            $this->rowNumber++;

            return $this->map($row);
        }));
    }

    /** Batasi ke ID yang tampil di tabel; false jika filter ID tidak dipakai */
    protected function filterIds(Builder $query): bool
    {
        if (empty($this->filters['ids'])) {
            return false;
        }

        $ids = $this->filters['ids'];
        $query->whereIn('id', is_string($ids) ? explode(',', $ids) : $ids);

        return true;
    }

    /** ID jadi penentu urutan terakhir agar tidak ada baris ganda/terlewat antar-tahap */
    protected function stream(Builder $query, string $column = 'created_at', string $direction = 'desc'): LazyCollection
    {
        return $query->orderBy($column, $direction)->orderBy('id', $direction)->lazy(self::CHUNK_SIZE);
    }

    protected function formatDate($value, string $format = 'd-m-Y'): string
    {
        return $value ? \Carbon\Carbon::parse($value)->format($format) : '';
    }
}
