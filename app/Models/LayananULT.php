<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananULT extends Model
{
    /** @use HasFactory<\Database\Factories\LayananULTFactory> */
    use HasFactory;
    protected $table = 'layanan_ult';
    protected $fillable = [
        'userid',
        'klasifikasilayananid',
        'timkerjaid',
        'tanggal',
        'nama',
        'asal',
        'perihal',
        'deskripsi',
        'bukti_tindaklanjut',
        'dokumen'
    ];  

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function klasifikasi_layanan()
    {
        return $this->belongsTo(KlasifikasiLayanan::class, 'klasifikasilayananid');
    }

    public function tim_kerja()
    {
        return $this->belongsTo(TimKerja::class, 'timkerjaid');
    }

    public function log_layanan_ult()
    {
        return $this->hasMany(LogLayananULT::class, 'layananultid');
    }

    public function tanda_terima() {
        return $this->hasOne(TandaTerima::class, 'layananultid');
    }
}
