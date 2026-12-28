<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Settings extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'app_name',
        'app_name_singkatan',
        'instansi',
        'instansi_singkatan',
        'theme_color',
        'favicon',
        'logo',
        'background_image',
        'link_tiktok',
        'link_x',
        'link_instagram',
        'link_facebook',
        'link_youtube',
        'cap_stempel',
    ];

    /** Cap stempel sebagai data URI dari public/images, null jika belum diunggah */
    public function capStempelDataUri(): ?string
    {
        $path = public_path('images/'.basename((string) $this->cap_stempel));

        return $this->cap_stempel && File::isFile($path)
            ? 'data:'.File::mimeType($path).';base64,'.base64_encode(File::get($path))
            : null;
    }
}
