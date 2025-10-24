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
        'tanda_tangan',
        'status_penerimaan_berkas',
        'tanggal_diterima',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
