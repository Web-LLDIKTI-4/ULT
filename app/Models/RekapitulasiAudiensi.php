<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapitulasiAudiensi extends Model
{
    protected $table = 'rekapitulasi_audiensi';

    protected $fillable = [
        'userid',
        'nama_tamu',
        'asal_tamu',
        'kontak',
        'tanggal_audiensi',
        'perihal',
        'catatan',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }
}
