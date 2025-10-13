<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanKlasifikasiLayanan extends Model
{
    protected $table = 'pengaduan_klasifikasi_layanan';

    protected $fillable = [
        'pengaduanid',
        'klasifikasilayananid',
    ];

    /**
     * Relationship to Pengaduan
     */
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }

    /**
     * Relationship to KlasifikasiLayanan
     */
    public function klasifikasiLayanan(): BelongsTo
    {
        return $this->belongsTo(KlasifikasiLayanan::class, 'klasifikasilayananid');
    }
}
