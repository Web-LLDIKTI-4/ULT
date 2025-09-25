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
        'logo',
        'background_image',
        'cap_stempel',
    ];
}
