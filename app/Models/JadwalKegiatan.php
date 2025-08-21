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
        'mulai_waktu_kegiatan',
        'selesai_waktu_kegiatan',
        'nama_kegiatan',
        'bersangkutan',
        'keterangan'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'userid');
    }
}
