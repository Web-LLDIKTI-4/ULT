<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogLayananULT extends Model
{
    /** @use HasFactory<\Database\Factories\LogLayananULTFactory> */
    use HasFactory;
    protected $table = 'log_layanan_ult';
    protected $fillable = [
        'layananultid',
        'activity',
        'description',
    ];

    public function layanan_ult()
    {
        return $this->belongsTo(LayananULT::class, 'layananultid');
    }
}
