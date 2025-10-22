<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriInformasi extends Model
{
    protected $table = 'kategori_informasi';

    protected $fillable = [
        'nama_kategori_informasi',
    ];

    /**
     * Relationship: KategoriInformasi has many BukuRegisterPelayananInformasiPublik
     */
    public function buku_register()
    {
        return $this->hasMany(BukuRegisterPelayananInformasiPublik::class, 'kategoriinformasiid');
    }
}
