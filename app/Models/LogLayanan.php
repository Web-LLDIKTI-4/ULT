<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogLayanan extends Model
{
    /** @use HasFactory<\Database\Factories\LogLayananFactory> */
    use HasFactory;
    protected $table = 'log_layanan';
    protected $fillable = [
        'layananid',
        'activity',
        'description'
    ];

    public function layanan() {
        return $this->belongsTo(Layanan::class, 'layananid');
    }
}
