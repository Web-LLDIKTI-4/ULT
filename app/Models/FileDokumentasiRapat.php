<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileDokumentasiRapat extends Model
{
    /** Folder di disk public */
    public const FOLDER = 'file_dokumentasi_rapat';

    protected $table = 'file_dokumentasi_rapat';

    protected $fillable = [
        'notulensi_rapat_id',
        'nama_file',
        'ukuran_file',
    ];

    public function notulensiRapat()
    {
        return $this->belongsTo(NotulensiRapat::class, 'notulensi_rapat_id');
    }

    public function path(): string
    {
        return self::FOLDER.'/'.$this->nama_file;
    }
}
