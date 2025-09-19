<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'userid',
        'platformid',
        'kategoripelaporid',
        'klasifikasilayananid',
        'statuspengaduanid',
        'statuslayananid',
        'timkerjaid',
        'tanggal',
        'nama',
        'deskripsi',
        'bukti_tindaklanjut',
        'tanggal_tindaklanjut'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }

    public function platform_pengaduan() {
        return $this->belongsTo(PlatformPengaduan::class, 'platformid');
    }

    public function kategori_pelapor() {
        return $this->belongsTo(KategoriPelapor::class, 'kategoripelaporid');
    }

    public function klasifikasi_layanan() {
        return $this->belongsTo(KlasifikasiLayanan::class, 'klasifikasilayananid');
    }

    public function status_tindak_lanjut() {
        return $this->belongsTo(StatusTindakLanjut::class, 'statustindaklanjutid');
    }

    public function status_pengaduan() {
        return $this->belongsTo(StatusPengaduan::class, 'statuspengaduanid');
    }

    public function tim_kerja() {
        return $this->belongsTo(TimKerja::class, 'timkerjaid');
    }

    public function log_pengaduan() {
        return $this->hasMany(LogLayanan::class, 'pengaduanid');
    }
}
