<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuRegisterPelayananInformasiPublik extends Model
{
    protected $table = 'buku_register_pelayanan_informasi_publik';

    protected $fillable = [
        'userid',
        'kategoriinformasiid',
        'nomor_register',
        'nama_pemohon',
        'alamat_pemohon',
        'kontak_pemohon',
        'informasi_yang_diminta',
        'tujuan_permintaan_informasi',
        'tanggal_permintaan_informasi',
        'tanggal_tanggapan_permohonan',
        'tanggal_penerimaan_keberatan',
        'alasan_pengajuan_keberatan',
        'tanggal_pemberian_dan_tanggapan',
        'komisi_informasi',
        'ptun_banding',
        'ma_kasasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function kategori_informasi()
    {
        return $this->belongsTo(KategoriInformasi::class, 'kategoriinformasiid');
    }
}
