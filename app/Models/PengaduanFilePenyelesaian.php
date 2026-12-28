<?php

namespace App\Models;

use App\Models\Concerns\BerkasPenyelesaian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanFilePenyelesaian extends Model
{
    use BerkasPenyelesaian;

    protected $table = 'pengaduan_file_penyelesaian';

    protected $fillable = [
        'pengaduanid',
        'nama_file',
        'path_file',
        'ukuran_file',
        'tipe_file',
    ];

    protected $casts = [
        'ukuran_file' => 'integer',
    ];

    /**
     * Relationship to Pengaduan
     */
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }
}
