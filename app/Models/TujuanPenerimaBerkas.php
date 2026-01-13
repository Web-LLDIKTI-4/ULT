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

    public function layananULT()
    {
        return $this->hasMany(LayananULT::class, 'petugas_penerima');
    }
}
