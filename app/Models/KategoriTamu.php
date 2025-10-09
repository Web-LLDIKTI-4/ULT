<?php

namespace App\Models;

use App\Models\Layanan;
use App\Models\Pengaduan;
use App\Models\LayananULT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriTamu extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriTamuFactory> */
    use HasFactory;
    protected $table = 'kategori_tamu';
    protected $fillable = [
        'id',
        'nama_kategori',
    ];

    public function pengaduan(){
        return $this->hasMany(Pengaduan::class, 'kategoritamuid');
    }

    public function layananULT(){
        return $this->hasMany(LayananULT::class, 'kategoritamuid');
    }
}
