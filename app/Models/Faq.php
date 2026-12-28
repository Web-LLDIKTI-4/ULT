<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';

    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'gambar',
    ];

    public function gambarUrl(): ?string
    {
        return $this->gambar ? route('dashboard.faq.gambar', $this) : null;
    }
}
