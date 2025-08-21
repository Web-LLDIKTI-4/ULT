<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPelayanan extends Model
{
    /** @use HasFactory<\Database\Factories\JenisPelayananFactory> */
    use HasFactory;
    protected $table = 'jenis_pelayanan';
    protected $fillable = [
        'nama_jenis_pelayanan'
    ];

    public function layanan() {
        return $this->hasMany(Layanan::class, 'jenispelayananid');
    }
}
