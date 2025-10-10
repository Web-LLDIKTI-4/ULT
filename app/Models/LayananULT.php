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
        'statuspengaduanid',
        'statustindaklanjutid',
        'tanggal',
        'nama',
        'asal',
        'dokumen',
        'nama_berkas',
        'jumlah_berkas',
        'kelengkapan',
        'kekurangan',
        'signature_menyerahkan',
        'signature_penerima',
        'deskripsi_layanan',
        'tanggal_pengaduan',
        'tanggal_penyelesaian_pengaduan',
        'tanggal_tindaklanjut',
        'deskripsi_pengaduan',
        'deskripsi_penyelesaian_pengaduan',
        'deskripsi_tindaklanjut',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_pengaduan' => 'date',
        'tanggal_penyelesaian_pengaduan' => 'date',
        'tanggal_tindaklanjut' => 'date',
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
        return $this->belongsToMany(KlasifikasiLayanan::class, 'layanan_ult_klasifikasi_layanan', 'layananultid', 'klasifikasilayananid');
    }

    public function tim_kerja()
    {
        return $this->belongsToMany(TimKerja::class, 'layanan_ult_tim_kerja', 'layananultid', 'timkerjaid');
    }

    public function file_penyelesaian()
    {
        return $this->hasMany(LayananUltFilePenyelesaian::class, 'layananultid');
    }

    // Alias untuk file_penyelesaian_list (digunakan untuk file penyelesaian pengaduan)
    public function file_penyelesaian_list()
    {
        return $this->hasMany(LayananUltFilePenyelesaian::class, 'layananultid');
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
}
