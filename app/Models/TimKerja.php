<?php

namespace App\Models;

use App\Models\Layanan;
use App\Models\LayananULT;
use App\Models\Pengaduan;

use Illuminate\Database\Eloquent\Model;

class TimKerja extends Model
{
    protected $table = 'tim_kerja';
    protected $fillable = [
        'id',
        'nama_tim',
    ];

    public function pengaduan() {
        return $this->belongsToMany(Pengaduan::class, 'pengaduan_tim_kerja', 'timkerjaid', 'pengaduanid');
    }

    public function layanan_ult() {
        return $this->belongsToMany(LayananULT::class, 'layanan_ult_tim_kerja', 'timkerjaid', 'layananultid');
    }
}
