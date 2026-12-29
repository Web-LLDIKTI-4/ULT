<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';

    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'nama_file',
        'path_file',
    ];

    public function fileUrl(): ?string
    {
        return $this->path_file ? route('dashboard.faq.file', $this) : null;
    }

    /** Jenis pratinjau di browser: "pdf", "gambar", atau null jika hanya bisa diunduh */
    public function jenisPratinjau(): ?string
    {
        return match (strtolower(pathinfo((string) $this->path_file, PATHINFO_EXTENSION))) {
            'pdf' => 'pdf',
            'jpg', 'jpeg', 'png', 'webp' => 'gambar',
            default => null,
        };
    }
}
