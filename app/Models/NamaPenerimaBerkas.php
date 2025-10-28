<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamaPenerimaBerkas extends Model
{
    protected $table = 'nama_penerima_berkas';

    protected $fillable = [
        'nama_penerima',
    ];

    public function penerimaanBerkasNonULT()
    {
        return $this->hasMany(PenerimaanBerkasNonULT::class, 'namapenerimaid');
    }
}
