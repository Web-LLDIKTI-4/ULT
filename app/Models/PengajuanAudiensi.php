<?php

namespace App\Models;

use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanAudiensi extends Model
{
    /** @use HasFactory<\Database\Factories\PengajuanAudiensiFactory> */
    use HasFactory;
    protected $table = 'pengajuan_audiensi';
    protected $fillable = [
        'userid',
        'tanggal_pertemuan',
        'waktu_pertemuan_start',
        'waktu_pertemuan_end',
        'perihal',
        'deskripsi',
        'catatan',
        'status',
        'tempat_pertemuan'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }

    public function log_pengajuan() {
        return $this->hasMany(LogPengajuan::class, 'pengajuanid');
    }
}
