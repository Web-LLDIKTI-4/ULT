<?php

namespace App\Models;

use App\Models\Layanan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KlasifikasiLayanan extends Model
{
    /** @use HasFactory<\Database\Factories\KlasifikasiLayananFactory> */
    use HasFactory;
    protected $table = 'klasifikasi_layanan';
    protected $fillable = [
        'id',
        'nama_klasifikasi'
    ];

    public function layanan() {
        return $this->hasMany(Layanan::class, 'klasifikasilayananid');
    }
}
