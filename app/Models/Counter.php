<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $fillable = ['name', 'serviceid', 'is_active'];

    // protected static function booted()
    // {
    //     static::addGlobalScope('roleBasedAccess', function(Builder $builder) {
    //         if (auth()->user()->role->id === 4) { // Assuming role ID 4 is for OPERATOR ULT
    //             $builder->where('id', auth()->user()->counterid);
    //         }
    //     });
    // }

    public function services()
    {
        return $this->belongsTo(Services::class, 'serviceid');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class, 'counterid');
    }

    // public function activeQueue()
    // {
    //     return $this->hasOne(Queue::class, 'counterid')->whereIn('status', ['waiting','serving']);
    // }

    // public function getHasNextQueueAttribute() {
    //     return Queue::where('serviceid', $this->serviceid)
    //         ->where('status', 'waiting')
    //         ->where(function($query){
    //             $query->where('counterid', $this->id)
    //                 ->orWhereNull('counterid');
    //         })->exists() 
    //     && $this->is_available;
    // }

    // public function getIsAvailableAttribute()
    // {
    //     $hasServingQueue = $this->queues()->where('status', 'serving')->exists();

    //     return !$hasServingQueue && $this->is_active;
    // }
}
