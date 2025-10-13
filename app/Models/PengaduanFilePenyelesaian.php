<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanFilePenyelesaian extends Model
{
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

    /**
     * Get file size in human readable format
     */
    public function getUkuranFileFormattedAttribute(): string
    {
        $bytes = $this->ukuran_file;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get full file path
     */
    public function getFullPathAttribute(): string
    {
        return storage_path('app/' . $this->path_file);
    }

    /**
     * Get file URL for download
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('pengaduan.file-penyelesaian.download', $this->id);
    }
}
