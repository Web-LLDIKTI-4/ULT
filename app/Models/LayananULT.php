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
        'jenislayananid',
        'kategoritamuid',
        'klasifikasilayananid',
        'timkerjaid',
        'statuspengaduanid',
        'statustindaklanjutid',
        'tanggal_masuk',
        'nama',
        'nama_instansi',
        'dokumen',
        'signature_menyerahkan',
        'signature_penerima',
        'tanggal_pengaduan',
        'deskripsi_layanan',
        'tanggal_penyelesaian_pengaduan',
        'deskripsi_pengaduan',
        'deskripsi_penyelesaian_pengaduan',
        'tanggal_tindaklanjut',
        'deskripsi_tindaklanjut',
    ];  

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function jenis_layanan()
    {
        return $this->belongsTo(JenisLayanan::class, 'jenislayananid');
    }

    public function kategori_tamu()
    {
        return $this->belongsTo(KategoriTamu::class, 'kategoritamuid');
    }

    public function klasifikasi_layanan()
    {
        return $this->belongsTo(KlasifikasiLayanan::class, 'klasifikasilayananid');
    }

    public function tim_kerja()
    {
        return $this->belongsTo(TimKerja::class, 'timkerjaid');
    }

    public function status_pengaduan()
    {
        return $this->belongsTo(StatusPengaduan::class, 'statuspengaduanid');
    }

    public function status_tindaklanjut()
    {
        return $this->belongsTo(StatusTindakLanjut::class, 'statustindaklanjutid');
    }

    public function log_layanan_ult()
    {
        return $this->hasMany(LogLayananULT::class, 'layananultid');
    }

    public function tanda_terima() {
        return $this->hasOne(TandaTerima::class, 'layananultid');
    }

    public function bukti_tindaklanjut() {
        return $this->hasMany(BuktiTindakLanjut::class, 'layananultid');
    }
}
