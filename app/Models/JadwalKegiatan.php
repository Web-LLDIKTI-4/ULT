<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    /** @use HasFactory<\Database\Factories\JadwalKegiatanFactory> */
    use HasFactory;
    protected $table = 'jadwal_kegiatan';
    protected $fillable = [
        'userid',
        'pjkegiatanid',
        'tanggal',
        'nama_kegiatan',
        'lokasi',
        'keterangan'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'userid');
    }

    public function pj_kegiatan(){
        return $this->belongsTo(PJKegiatan::class, 'pjkegiatanid');
    }
}
