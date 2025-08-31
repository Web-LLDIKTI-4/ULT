<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PJKegiatan extends Model
{
    /** @use HasFactory<\Database\Factories\PJKegiatanFactory> */
    use HasFactory;
    protected $table = 'pj_kegiatan';
    protected $fillable = [
        'nama_pj'
    ];

    public function jadwal_kegiatan() {
        return $this->hasMany(JadwalKegiatan::class, 'pjkegiatanid');
    }   
}
