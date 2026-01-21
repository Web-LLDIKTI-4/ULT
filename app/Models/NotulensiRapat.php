<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotulensiRapat extends Model
{
    protected $table = 'notulensi_rapat';

    protected $fillable = [
        'nama_rapat',
        'tanggal_rapat',
        'nama_pemimpin_rapat',
        'peserta_rapat',
        'deskripsi'
    ];

    public function fileDokumentasiRapat()
    {
        return $this->hasMany(FileDokumentasiRapat::class, 'notulensi_rapat_id');
    }

    public function fileRapat()
    {
        return $this->hasMany(FileRapat::class, 'notulensi_rapat_id');
    }
}
