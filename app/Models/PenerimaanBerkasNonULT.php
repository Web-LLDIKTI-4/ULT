<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanBerkasNonULT extends Model
{
    protected $table = 'penerimaan_berkas_non_ult';

    protected $fillable = [
        'userid',
        'namapenerimaid',
        'tujuanpenerimaid',
        'nama_pengirim',
        'tanggal_surat_masuk',
        'nama_berkas',
        'nama_penerima_berkas',
        'asal_pengirim',
        'tanda_tangan',
        'status_penerimaan_berkas',
        'tanggal_diterima',
        'tanda_tangan_pegawai',
        'tanggal_diterima_pegawai',
    ];

    protected $cast = [
        'tanggal_surat_masuk' => 'datetime',
        'tanggal_diterima' => 'datetime',
        'tanggal_diterima_pegawai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function namaPenerimaBerkas()
    {
        return $this->belongsTo(NamaPenerimaBerkas::class, 'namapenerimaid');
    }

    public function tujuanPenerimaBerkas()
    {
        return $this->belongsTo(TujuanPenerimaBerkas::class, 'tujuanpenerimaid');
    }
}
