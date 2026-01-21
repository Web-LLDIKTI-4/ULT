<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileDokumentasiRapat extends Model
{
    protected $table = 'file_dokumentasi_rapat';

    protected $fillable = [
        'notulensi_rapat_id',
        'nama_file',
        'ukuran_file',
    ];

    public function notulensiRapat()
    {
        return $this->belongsTo(NotulensiRapat::class, 'notulensi_rapat_id');
    }
}
