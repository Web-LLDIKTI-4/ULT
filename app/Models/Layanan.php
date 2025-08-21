<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    /** @use HasFactory<\Database\Factories\LayananFactory> */
    use HasFactory;
    protected $table = 'layanan';
    protected $fillable = [
        'id',
        'userid',
        'jenispelayananid',
        'kategoripelaporid',
        'klasifikasilayananid',
        'statuslayananid',
        'timkerjaid',
        'tanggal_masuk',
        'nama_pelapor',
        'deskripsi_pengaduan',
        'bukti_tindak_lanjut',
        'tanggal_tindak_lanjut'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }

    public function jenis_pelayanan() {
        return $this->belongsTo(JenisPelayanan::class, 'jenispelayananid');
    }

    public function kategori_pelapor() {
        return $this->belongsTo(KategoriPelapor::class, 'kategoripelaporid');
    }

    public function klasifikasi_layanan() {
        return $this->belongsTo(KlasifikasiLayanan::class, 'klasifikasilayananid');
    }

    public function status_layanan() {
        return $this->belongsTo(StatusLayanan::class, 'statuslayananid');
    }

    public function tim_kerja() {
        return $this->belongsTo(TimKerja::class, 'timkerjaid');
    }

    public function log_pengaduan() {
        return $this->hasMany(LogPengaduan::class, 'layananid');
    }
}
