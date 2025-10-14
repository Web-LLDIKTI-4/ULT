<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TandaTerima extends Model
{
    /** @use HasFactory<\Database\Factories\TandaTerimaFactory> */
    use HasFactory;
    protected $table = 'tanda_terima';
    protected $fillable = [
        'layananultid',
        'nama_berkas',
        'jumlah_berkas',
        'lampiran',
        'kelengkapan',
        'kekurangan'
    ];

    public function layananULT() {
        return $this->belongsTo(LayananULT::class, 'layananultid');
    }
}
