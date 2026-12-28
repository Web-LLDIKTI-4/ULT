<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'tanggal',
        'nama',
        'jenis_asal',
        'asal',
        'kode_pt',
        'deskripsi_layanan',
        'statustindaklanjutid',
        'deskripsi_tindaklanjut',
        'statuspengaduanid',
        'deskripsi_pengaduan',
        'tanggal_penyelesaian_pengaduan',
        'status_penerimaan_berkas',
        'tanggal_diterima',
        'tanda_tangan_pegawai',
        'tanggal_diterima_pegawai',
        'dokumen',
        'petugas_penerima',
        'namapenerimaid',
        'signature_otomatis_tamu',
        'signature_tamu',
        'signature_otomatis_petugas',
        'signature_petugas',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'tanggal_penyelesaian_pengaduan' => 'date',
        'tanggal_diterima' => 'datetime',
        'tanggal_diterima_pegawai' => 'datetime',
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

    public function standar_pelayanan()
    {
        return $this->belongsToMany(StandarPelayanan::class, 'layanan_ult_standar_pelayanan', 'layananultid', 'standarpelayananid');
    }

    /** Gabungan nama klasifikasi layanan dan standar pelayanan publik */
    protected function klasifikasiLabel(): Attribute
    {
        return Attribute::get(fn () => $this->klasifikasi_layanan->pluck('nama_klasifikasi')
            ->concat($this->standar_pelayanan->pluck('nama'))
            ->join(', '));
    }

    public function scopeCariKlasifikasi(Builder $query, string $keyword): void
    {
        $query->where(fn ($q) => $q
            ->whereHas('klasifikasi_layanan', fn ($k) => $k->where('nama_klasifikasi', 'like', "%{$keyword}%"))
            ->orWhereHas('standar_pelayanan', fn ($s) => $s->where('nama', 'like', "%{$keyword}%")));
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

    public function tanda_terima()
    {
        return $this->hasOne(TandaTerima::class, 'layananultid');
    }

    public function tujuan_penerima_berkas()
    {
        return $this->belongsTo(TujuanPenerimaBerkas::class, 'petugas_penerima');
    }

    public function petugas_penerima()
    {
        return $this->belongsTo(User::class, 'petugas_penerima');
    }

    public function nama_penerima_berkas()
    {
        return $this->belongsTo(TujuanPenerimaBerkas::class, 'namapenerimaid');
    }
}
