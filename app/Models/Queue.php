<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $fillable = [
        'serviceid',
        'counterid',
        'number',
        'status',
        'called_at',
        'served_at',
        'canceled_at',
        'finished_at'
    ];

    // public function getKioskLabelAttribute()
    // {
    //     if ($this->status === 'waiting') return "Dipanggil";

    //     if ($this->status === 'serving') return "Dilayani";

    //     return '';
    // }

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'counterid');
    }

    public function services()
    {
        return $this->belongsTo(Services::class, 'serviceid');
    }
}
