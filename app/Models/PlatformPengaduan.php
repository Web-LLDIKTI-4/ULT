<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformPengaduan extends Model
{
    protected $table = 'platform_pengaduan';
    protected $fillable = [
        'nama_platform'
    ];

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class, 'platformid');
    }
}
