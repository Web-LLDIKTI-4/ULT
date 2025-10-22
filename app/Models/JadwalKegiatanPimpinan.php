<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKegiatanPimpinan extends Model
{
    protected $table = 'jadwal_kegiatan_pimpinan';

    protected $fillable = [
        'userid',
        'nama_kegiatan',
        'tanggal',
        'lokasi',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    /**
     * Relationship: JadwalKegiatanPimpinan belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
