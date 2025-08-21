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
        'tanggal_kegiatan_mulai',
        'tanggal_kegiatan_selesai',
        'nama_kegiatan',
        'bersangkutan',
        'lokasi',
        'keterangan'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'userid');
    }
}
