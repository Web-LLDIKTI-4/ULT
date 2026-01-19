<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPenerimaBerkas extends Model
{
    protected $table = 'tujuan_penerima_berkas';

    protected $fillable = [
        'tujuan_penerima',
    ];

    public function penerimaanBerkasNonULT()
    {
        return $this->hasMany(PenerimaanBerkasNonULT::class, 'tujuanpenerimaid');
    }

    public function layanan_ult()
    {
        return $this->hasMany(LayananULT::class, 'petugas_penerima');
    }

    public function layanan_ult_penerima()
    {
        return $this->hasMany(LayananULT::class, 'namapenerimaid');
    }
}
