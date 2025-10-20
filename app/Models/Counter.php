<?php

namespace App\Models;

use App\Services\ProductionApiClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Counter extends Model
{
    protected $fillable = ['userid', 'name', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class, 'counterid');
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Sync to production after create
        static::created(function ($counter) {
            try {
                $api = new ProductionApiClient;
                if ($api->isEnabled()) {
                    $api->syncCounter([
                        'name' => $counter->name,
                        'code' => $counter->id,
                        'is_active' => $counter->is_active,
                        'created_at' => $counter->created_at,
                        'updated_at' => $counter->updated_at,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to sync counter to production', [
                    'counterid' => $counter->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        // Sync to production after update
        static::updated(function ($counter) {
            try {
                $api = new ProductionApiClient;
                if ($api->isEnabled()) {
                    $api->syncCounter([
                        'name' => $counter->name,
                        'code' => $counter->id,
                        'is_active' => $counter->is_active,
                        'created_at' => $counter->created_at,
                        'updated_at' => $counter->updated_at,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to update counter in production', [
                    'counterid' => $counter->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        // Sync to production after delete
        static::deleted(function ($counter) {
            try {
                $api = new ProductionApiClient;
                if ($api->isEnabled()) {
                    $api->deleteCounter($counter->id);
                }
            } catch (\Exception $e) {
                Log::error('Failed to delete counter from production', [
                    'counterid' => $counter->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }
}
