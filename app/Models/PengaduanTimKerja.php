<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanTimKerja extends Model
{
    protected $table = 'pengaduan_tim_kerja';

    protected $fillable = [
        'pengaduanid',
        'timkerjaid',
    ];

    /**
     * Relationship to Pengaduan
     */
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }

    /**
     * Relationship to TimKerja
     */
    public function timKerja(): BelongsTo
    {
        return $this->belongsTo(TimKerja::class, 'timkerjaid');
    }
}
