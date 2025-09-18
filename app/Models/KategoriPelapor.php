<?php

namespace App\Models;

use App\Models\Layanan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPelapor extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriPelaporFactory> */
    use HasFactory;
    protected $table = 'kategori_pelapor';
    protected $fillable = [
        'id',
        'nama_kategori',
    ];

    public function pengaduan(){
        return $this->hasMany(Pengaduan::class, 'kategoripelaporid');
    }
}
