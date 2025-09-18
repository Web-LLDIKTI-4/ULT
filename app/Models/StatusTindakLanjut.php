<?php

namespace App\Models;

use App\Models\Layanan;
use Illuminate\Database\Eloquent\Model;

class StatusTindakLanjut extends Model
{
    protected $table = 'status_tindaklanjut';
    protected $fillable = [
        'id',
        'nama_status_tindaklanjut'
    ];

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class, 'statustindaklanjutid');
    }
}
