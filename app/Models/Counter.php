<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $fillable = ['name', 'is_active'];

    public function queues()
    {
        return $this->hasMany(Queue::class, 'counterid');
    }
}
