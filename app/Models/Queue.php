<?php

namespace App\Models;

use App\Services\ProductionApiClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    public const STATUS = [
        'waiting' => 'Sedang Menunggu',
        'served' => 'Sedang Dipanggil',
        'finished' => 'Selesai',
    ];

    protected $fillable = [
        'counterid',
        'number',
        'status',
        'called_at',
        'canceled_at',
        'finished_at',
    ];

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'counterid');
    }

    /** Sumber halaman Data Antrian: production bila sync aktif, selain itu database lokal */
    public static function sumber(): Builder
    {
        return (new ProductionApiClient)->isEnabled() ? static::on('production_api') : static::query();
    }

    /** Filter yang sama untuk tabel, export, dan hapus di halaman Data Antrian */
    public function scopeTampilan(Builder $query, array $filters): void
    {
        $query->periode($filters['filter_col_periode'] ?? null, $filters['filter_col_bulan'] ?? null)
            ->cari($filters['query'] ?? null);
    }

    /** Kosong/tidak valid = hari ini, ALL = semua tahun, angka = tahun. Bulan opsional. */
    public function scopePeriode(Builder $query, mixed $periode, mixed $bulan = null): void
    {
        $tahun = filter_var($periode, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1970, 'max_range' => 9999]]);

        if ($periode !== 'ALL' && $tahun === false) {
            $query->whereDate('created_at', now()->toDateString());

            return;
        }

        $bulan = filter_var($bulan, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);

        $query->when($tahun !== false, fn ($q) => $q->whereYear('created_at', $tahun))
            ->when($bulan !== false, fn ($q) => $q->whereMonth('created_at', $bulan));
    }

    public function scopeCari(Builder $query, mixed $kata): void
    {
        if (is_string($kata) && trim($kata) !== '') {
            $query->whereAny(['number', 'called_at', 'finished_at', 'created_at', 'status'], 'like', '%'.trim($kata).'%');
        }
    }

    // Auto-sync DISABLED - hanya sync manual dari PrintAntrianController
}
