<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Panduan extends Model
{
    /** @use HasFactory<\Database\Factories\PanduanFactory> */
    use HasFactory;
    protected $table = 'panduan';
    protected $fillable = [
        'judul',
        'deskripsi',
        'nama_file',
    ];
    
}
