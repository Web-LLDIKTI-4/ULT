<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductionApiClient
{
    protected $apiUrl;
    protected $apiToken;
    protected $enabled;

    public function __construct()
    {
        $this->apiUrl = env('PRODUCTION_API_URL');
        $this->apiToken = env('PRODUCTION_API_TOKEN');
        $this->enabled = env('SYNC_TO_PRODUCTION', false);
    }

    /**
     * Check if production sync is enabled and configured
     */
    public function isEnabled(): bool
    {
        return $this->enabled && !empty($this->apiUrl) && !empty($this->apiToken);
    }

    /**
     * Test connection to production API
     */
    public function testConnection(): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'Production sync is disabled or not configured'
            ];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'test'
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Connection successful',
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'message' => 'API returned error: ' . $response->status()
            ];

        } catch (\Exception $e) {
            Log::error('Production API connection failed', [
                'error' => $e->getMessage(),
                'url' => $this->apiUrl
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get all counters from production
     */
    public function getCounters(): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'counters'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Failed to fetch counters from production', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Get queues from production
     */
    public function getQueues(?string $date = null): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'queues',
                    'date' => $date ?? date('Y-m-d')
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Failed to fetch queues from production', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Sync counter to production
     */
    public function syncCounter(array $counterData): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => 'INSERT INTO counters (name, code, is_active, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name), is_active=VALUES(is_active), updated_at=NOW()',
                    'params' => [
                        $counterData['name'],
                        $counterData['code'],
                        $counterData['is_active'] ?? 1,
                    ]
                ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Failed to sync counter to production', [
                'error' => $e->getMessage(),
                'data' => $counterData
            ]);
            return false;
        }
    }

    /**
     * Sync queue to production
     */
    public function syncQueue(array $queueData): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        try {
            // Convert Carbon instances to MySQL datetime format if needed
            $calledAt = $queueData['called_at'] ?? null;
            if ($calledAt && ($calledAt instanceof \Carbon\Carbon || $calledAt instanceof \Illuminate\Support\Carbon)) {
                $calledAt = $calledAt->format('Y-m-d H:i:s');
            }
            
            $finishedAt = $queueData['finished_at'] ?? null;
            if ($finishedAt && ($finishedAt instanceof \Carbon\Carbon || $finishedAt instanceof \Illuminate\Support\Carbon)) {
                $finishedAt = $finishedAt->format('Y-m-d H:i:s');
            }

            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => 'INSERT INTO queues (number, counterid, status, called_at, finished_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status), called_at=VALUES(called_at), finished_at=VALUES(finished_at), updated_at=NOW()',
                    'params' => [
                        $queueData['number'],
                        $queueData['counterid'] ?? null,
                        $queueData['status'] ?? 'waiting',
                        $calledAt,
                        $finishedAt,
                    ]
                ]);

            if ($response->successful()) {
                $result = $response->json();
                Log::info('✅ Queue synced to production', [
                    'number' => $queueData['number'],
                    'result' => $result
                ]);
                return true;
            }

            Log::error('❌ Failed to sync queue - HTTP Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'data' => $queueData
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('Failed to sync queue to production', [
                'error' => $e->getMessage(),
                'data' => $queueData
            ]);
            return false;
        }
    }

    /**
     * Update queue status in production
     */
    public function updateQueueStatus(string $number, string $status, ?string $calledAt = null, ?string $finishedAt = null): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        try {
            $params = [$status];
            $sql = 'UPDATE queues SET status = ?, updated_at = NOW()';

            if ($calledAt) {
                $sql .= ', called_at = ?';
                $params[] = $calledAt;
            }

            if ($finishedAt) {
                $sql .= ', finished_at = ?';
                $params[] = $finishedAt;
            }

            $sql .= ' WHERE number = ?';
            $params[] = $number;

            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => $sql,
                    'params' => $params
                ]);

            if ($response->successful()) {
                $result = $response->json();
                Log::info('✅ Queue status updated in production', [
                    'number' => $number,
                    'status' => $status,
                    'result' => $result
                ]);
                return true;
            }

            Log::error('❌ Failed to update queue status - HTTP Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'number' => $number
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('Failed to update queue status in production', [
                'error' => $e->getMessage(),
                'number' => $number,
                'status' => $status
            ]);
            return false;
        }
    }

    /**
     * Delete counter from production
     */
    public function deleteCounter(int $id): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => 'DELETE FROM counters WHERE id = ?',
                    'params' => [$id]
                ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Failed to delete counter from production', [
                'error' => $e->getMessage(),
                'id' => $id
            ]);
            return false;
        }
    }

    /**
     * Get last queue number from production
     */
    public function getLastQueueNumber(string $prefix): ?string
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => 'SELECT number FROM queues WHERE DATE(created_at) = CURDATE() AND number LIKE ? ORDER BY id DESC LIMIT 1',
                    'params' => [$prefix . '%']
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['data']) && isset($data['data'][0]['number'])) {
                    return $data['data'][0]['number'];
                }
            }

            return null;

        } catch (\Exception $e) {
            Log::error('Failed to get last queue number from production', [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Check if queue number exists in production for specific date
     */
    public function checkQueueExists(string $queueNumber, string $date): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'action' => 'query',
                    'sql' => 'SELECT COUNT(*) as count FROM queues WHERE number = ? AND DATE(created_at) = ?',
                    'params' => [$queueNumber, $date]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['data']) && isset($data['data'][0]['count'])) {
                    return $data['data'][0]['count'] > 0;
                }
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Failed to check queue exists in production', [
                'error' => $e->getMessage(),
                'queue_number' => $queueNumber,
                'date' => $date
            ]);
            return false;
        }
    }

    // Setting
    // public function getSetting(string $key): ?string
    // {
    //     if (!$this->isEnabled()) {
    //         return null;
    //     }

    //     try {
    //         $response = Http::timeout(10)
    //             ->withHeaders([
    //                 'Authorization' => 'Bearer ' . $this->apiToken,
    //                 'Accept' => 'application/json',
    //             ])
    //             ->post($this->apiUrl, [
    //                 'action' => 'query',
    //                 'sql' => 'SELECT value FROM settings WHERE `key` = ? LIMIT 1',
    //                 'params' => [$key]
    //             ]);

    //         if ($response->successful()) {
    //             $data = $response->json();
    //             $first = !empty($data['data']) ? $data['data'][0] : null;
    //             return $first['value'] ?? null;
    //         }

    //         return null;

    //     } catch (\Exception $e) {
    //         Log::error('Failed to get setting from production', [
    //             'error' => $e->getMessage(),
    //             'key' => $key
    //         ]);
    //         return null;
    //     }
    // }
}
