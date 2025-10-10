<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LayananUltFilePenyelesaian extends Model
{
    use HasFactory;

    protected $table = 'layanan_ult_file_penyelesaian';

    protected $fillable = [
        'layananultid',
        'nama_file',
        'path_file',
        'ukuran_file',
        'tipe_file',
    ];

    protected static function boot()
    {
        parent::boot();

        // Event listener untuk menghapus file ketika record dihapus
        static::deleting(function ($filePenyelesaian) {
            if ($filePenyelesaian->path_file) {
                // Hapus file dari storage menggunakan path_file yang benar
                Storage::disk('public')->delete($filePenyelesaian->path_file);
            }
        });
    }

    public function layanan_ult()
    {
        return $this->belongsTo(LayananULT::class, 'layananultid');
    }

    /**
     * Get the full URL for the file
     */
    public function getFileUrlAttribute()
    {
        return $this->path_file ? asset('storage/' . $this->path_file) : null;
    }

    /**
     * Get the file size in human readable format
     */
    public function getFormattedSizeAttribute()
    {
        if (!$this->ukuran_file) return 'Unknown';
        
        $bytes = $this->ukuran_file;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
