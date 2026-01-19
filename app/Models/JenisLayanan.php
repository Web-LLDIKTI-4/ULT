<?php

namespace App\Models;

use App\Models\LayananULT;

use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    protected $table = 'jenis_layanan';
    protected $fillable = ['nama_layanan'];

    public function layanan_ult() {
        return $this->hasMany(LayananULT::class, 'jenislayananid');
    }
}
