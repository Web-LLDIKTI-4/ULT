<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    protected $table = 'jenis_layanan';
    protected $fillable = ['nama_layanan'];

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class, 'jenislayananid');
    }

    public function layanan_ult() {
        return $this->hasMany(LayananULT::class, 'jenislayananid');
    }
}
