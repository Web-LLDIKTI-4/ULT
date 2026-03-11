<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PergururanTinggi extends Model
{
    protected $table = 'perguruan_tinggi';

    protected $fillable = [
        'kode_pt',
        'nama_pt',
        'apt',
        'alamat_pt',
        'jenis_pt',
        'jumlah_program_studi',
        'domisili',
        'provinsi',
    ];

    protected $casts = [
        'jumlah_program_studi' => 'integer',
    ];

    public function kontakPimpinan()
    {
        return $this->hasMany(KontakPimpinanPT::class, 'perguruantinggiid');
    }
}
