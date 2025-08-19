<?php

namespace App\Models;

use App\Models\Layanan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPengaduan extends Model
{
    /** @use HasFactory<\Database\Factories\LogPengaduanFactory> */
    use HasFactory;
    protected $table = 'log_pengaduan';
    protected $fillable = [
        'layananid',
        'activity',
        'description'
    ];

    public function layanan() {
        return $this->belongsTo(Layanan::class, 'layananid');
    }
}
