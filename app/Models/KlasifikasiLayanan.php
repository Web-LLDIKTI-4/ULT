<?php

namespace App\Models;

use App\Models\Layanan;
use App\Models\LayananULT;
use App\Models\Pengaduan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KlasifikasiLayanan extends Model
{
    /** @use HasFactory<\Database\Factories\KlasifikasiLayananFactory> */
    use HasFactory;
    protected $table = 'klasifikasi_layanan';
    protected $fillable = [
        'id',
        'nama_klasifikasi'
    ];

    public function pengaduan() {
        return $this->belongsToMany(Pengaduan::class, 'pengaduan_klasifikasi_layanan', 'klasifikasilayananid', 'pengaduanid');
    }

    public function layanan_ult() {
        return $this->belongsToMany(LayananULT::class, 'layanan_ult_klasifikasi_layanan', 'klasifikasilayananid', 'layananultid');
    }
}
