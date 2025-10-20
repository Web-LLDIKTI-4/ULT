<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $fillable = ['userid', 'name',  'called_at', 'finished_at', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class, 'counterid');
    }

    // Auto-sync DISABLED - counters tidak perlu sync ke production
}
