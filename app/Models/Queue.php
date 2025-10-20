<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $fillable = [
        'counterid',
        'number',
        'status',
        'called_at',
        'canceled_at',
        'finished_at',
    ];

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'counterid');
    }

    // Auto-sync DISABLED - hanya sync manual dari PrintAntrianController
}
