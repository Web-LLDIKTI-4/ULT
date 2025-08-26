<?php

namespace App\Models;

use App\Models\Layanan;
use App\Models\LayananULT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimKerja extends Model
{
    /** @use HasFactory<\Database\Factories\TimKerjaFactory> */
    use HasFactory;
    protected $table = 'tim_kerja';
    protected $fillable = [
        'id',
        'nama_tim',
    ];

    public function layanan() {
        return $this->hasMany(Layanan::class, 'timkerjaid');
    }

    public function layanan_ult() {
        return $this->hasMany(LayananULT::class, 'timkerjaid');
    }
}
