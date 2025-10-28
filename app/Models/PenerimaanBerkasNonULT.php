<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanBerkasNonULT extends Model
{
    protected $table = 'penerimaan_berkas_non_ult';

    protected $fillable = [
        'userid',
        'nama_pengirim',
        'tujuan',
        'nama_penerima',
        'tanggal_surat_masuk',
        'tanda_tangan',
        'status_penerimaan_berkas',
        'tanggal_diterima',
    ];

    protected $cast = [
        'tanggal_surat_masuk' => 'datetime',
        'tanggal_diterima' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
