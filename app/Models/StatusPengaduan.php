<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPengaduan extends Model
{
    protected $table = 'status_pengaduan';
    protected $fillable = ['nama_status_pengaduan'];

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'statuspengaduanid');
    }
}
