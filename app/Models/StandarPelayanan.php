<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandarPelayanan extends Model
{
    protected $table = 'standar_pelayanan';

    protected $fillable = [
        'nama',
        'deskripsi',
        'nama_file',
        'path_file',
    ];

    public function layanan_ult()
    {
        return $this->belongsToMany(LayananULT::class, 'layanan_ult_standar_pelayanan', 'standarpelayananid', 'layananultid');
    }

    /** Jenis pratinjau di browser: "pdf", "gambar", atau null jika hanya bisa diunduh */
    public function jenisPratinjau(): ?string
    {
        return match (strtolower(pathinfo((string) $this->path_file, PATHINFO_EXTENSION))) {
            'pdf' => 'pdf',
            'jpg', 'jpeg', 'png' => 'gambar',
            default => null,
        };
    }
}
