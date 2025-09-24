<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPengaduan extends Model
{
    protected $table = 'log_pengaduan';
    protected $fillable = [
        'pengaduanid',
        'activity',
        'description'
    ];

    public function pengaduan() {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }
}
