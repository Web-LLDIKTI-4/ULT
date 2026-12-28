<?php

namespace App\Models;

use App\Models\Concerns\BerkasPenyelesaian;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananUltFilePenyelesaian extends Model
{
    use BerkasPenyelesaian, HasFactory;

    protected $table = 'layanan_ult_file_penyelesaian';

    protected $fillable = [
        'layananultid',
        'nama_file',
        'path_file',
        'ukuran_file',
        'tipe_file',
    ];

    public function layanan_ult()
    {
        return $this->belongsTo(LayananULT::class, 'layananultid');
    }
}
