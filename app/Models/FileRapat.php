<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileRapat extends Model
{
    protected $table = 'file_rapat';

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
