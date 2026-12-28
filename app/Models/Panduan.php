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
        'path_file',
    ];

    /** Jenis pratinjau di halaman detail: hanya PDF, gambar, dan video yang bisa dibuka browser */
    public function bisaDipratinjau(): bool
    {
        return (bool) preg_match('/\.(pdf|jpe?g|png|mp4)$/i', (string) $this->nama_file);
    }
}
