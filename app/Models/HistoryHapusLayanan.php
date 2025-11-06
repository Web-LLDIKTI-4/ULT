<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryHapusLayanan extends Model
{
    protected $table = 'history_hapus_layanan';

    protected $fillable = [
        'userid',
        'layanan',
        'platform_layanan',
        'kategori_tamu_pelapor',
        'jenis_layanan',
        'klasifikasi_layanan',
        'tim_kerja',
        'nama',
        'asal',
        'nomor_agenda',
        'tanggal_layanan',
        'alasan_hapus',
        'tanggal_hapus',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
