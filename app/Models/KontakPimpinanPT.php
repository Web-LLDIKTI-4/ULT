<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontakPimpinanPT extends Model
{
    protected $table = 'kontak_pimpinan_pt';

    protected $fillable = [
        'perguruantinggiid',
        'nama_pimpinan',
        'kontak',
        'kontak_humas_pic',
        'sudah_di_group',
        'status_update',
    ];

    public function perguruanTinggi()
    {
        return $this->belongsTo(PergururanTinggi::class, 'perguruantinggiid');
    }
}
