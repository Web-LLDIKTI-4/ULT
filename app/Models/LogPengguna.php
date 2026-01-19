<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPengguna extends Model
{
    protected $table = 'log_pengguna';

    protected $fillable = [
        'userid',
        'aktivitas',
        'ip_address',
        'lokasi',
        'user_agent',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
