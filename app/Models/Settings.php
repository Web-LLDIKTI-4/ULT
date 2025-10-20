<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
