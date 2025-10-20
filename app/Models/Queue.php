<?php

namespace App\Models;

use App\Services\ProductionApiClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Queue extends Model
{
    protected $fillable = [
        'counterid',
        'number',
        'status',
        'called_at',
        'served_at',
        'canceled_at',
        'finished_at',
    ];

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'counterid');
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Sync to production after create
        static::created(function ($queue) {
            try {
                $api = new ProductionApiClient;
                if ($api->isEnabled()) {
                    $api->syncQueue([
                        'number' => $queue->number,
                        'counterid' => $queue->counterid,
                        'jenis_layanan_id' => null,
                        'status' => $queue->status,
                        'called_at' => $queue->called_at,
                        'finished_at' => $queue->finished_at,
                        'created_at' => $queue->created_at,
                        'updated_at' => $queue->updated_at,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to sync queue to production', [
                    'queue_id' => $queue->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        // Sync to production after update
        static::updated(function ($queue) {
            try {
                $api = new ProductionApiClient;
                if ($api->isEnabled()) {
                    $api->updateQueueStatus(
                        $queue->number,
                        $queue->status,
                        $queue->called_at,
                        $queue->finished_at
                    );
                }
            } catch (\Exception $e) {
                Log::error('Failed to update queue in production', [
                    'queueid' => $queue->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }
}
