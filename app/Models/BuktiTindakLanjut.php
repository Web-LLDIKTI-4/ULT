<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiTindakLanjut extends Model
{
    protected $table = 'bukti_tindaklanjut';
    protected $fillable = [
        'pengaduanid',
        'file_name'
    ];

    public function pengaduan() {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }
}
