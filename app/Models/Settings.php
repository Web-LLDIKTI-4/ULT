<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Settings extends Model
{
    use HasFactory;
    protected $table = 'settings';
    protected $fillable = [
        'app_name',
        'instansi',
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
}
