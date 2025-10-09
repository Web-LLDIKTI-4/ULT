<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'id',
        'userid',
        'platformid',
        'kategoritamuid',
        'klasifikasilayananid',
        'statuspengaduanid',
        'statustindaklanjutid',
        'timkerjaid',
        'tanggal_pengaduan',
        'identitas_pelapor',
        'nama_instansi',
        'nomor_agenda',
        'tanggal_penyelesaian_pengaduan',
        'tanggal_tindaklanjut',
        'bukti_dokumen_tindaklanjut',
        'deskripsi_tindaklanjut',
        'deskripsi_pengaduan',
        'deskripsi_penyelesaian_pengaduan',
    ];

    protected $casts = [
        'tanggal_pengaduan' => 'date',
        'tanggal_penyelesaian_pengaduan' => 'date',
        'tanggal_tindaklanjut' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }

    public function platform_pengaduan() {
        return $this->belongsTo(PlatformPengaduan::class, 'platformid');
    }

    public function kategori_tamu() {
        return $this->belongsTo(KategoriTamu::class, 'kategoritamuid');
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

    public function bukti_tindaklanjut() {
        return $this->hasMany(BuktiTindakLanjut::class, 'pengaduanid');
    }
}
