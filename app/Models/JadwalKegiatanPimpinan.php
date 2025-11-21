<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKegiatanPimpinan extends Model
{
    protected $table = 'jadwal_kegiatan_pimpinan';

    protected $fillable = [
        'userid',
        'tanggal_mulai_acara',
        'tanggal_selesai_acara',
        'nama_kegiatan',
        'tempat_kegiatan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai_acara' => 'datetime',
        'tanggal_selesai_acara' => 'datetime',
    ];

    /**
     * Relationship: JadwalKegiatanPimpinan belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
