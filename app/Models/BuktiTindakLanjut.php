<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BuktiTindakLanjut extends Model
{
    protected $table = 'bukti_tindaklanjut';
    protected $fillable = [
        'pengaduanid',
        'layananultid',
        'file_name'
    ];

    protected static function boot()
    {
        parent::boot();

        // Event listener untuk menghapus file ketika record dihapus
        static::deleting(function ($buktiTindakLanjut) {
            if ($buktiTindakLanjut->file_name) {
                // Hapus file dari storage
                Storage::disk('public')->delete('dokumen-bukti-tindaklanjut/' . $buktiTindakLanjut->file_name);
            }
        });
    }

    public function pengaduan() {
        return $this->belongsTo(Pengaduan::class, 'pengaduanid');
    }

    public function layanan_ult() {
        return $this->belongsTo(LayananULT::class, 'layananultid');
    }
}
