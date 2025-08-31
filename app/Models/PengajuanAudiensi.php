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
        'tanggal',
        'perihal',
        'deskripsi',
        'status',
        'pelaksanaan', // Added pelaksanaan field
        'tempat_pertemuan',
        'link_meeting',
        'catatan',
        'created_at',
        'updated_at',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'userid');
    }
}
