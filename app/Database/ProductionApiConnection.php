<?php

namespace App\Database;

use App\Services\ProductionApiClient;
use Illuminate\Database\MySqlConnection;
use LogicException;

/** Koneksi ke database production lewat API: hanya SELECT dan hapus antrian ber-filter. */
class ProductionApiConnection extends MySqlConnection
{
    public function __construct(private ProductionApiClient $client, array $config)
    {
        parent::__construct(
            fn () => throw new LogicException('Koneksi production_api tidak menerima perintah tulis ini.'),
            '',
            '',
            $config
        );
    }

    public function select($query, $bindings = [], $useReadPdo = true)
    {
        return array_map(
            fn ($row) => (object) $row,
            $this->client->select($query, $this->prepareBindings($bindings))
        );
    }

    public function delete($query, $bindings = [])
    {
        if (! str_starts_with($query, 'delete from `queues` where ')) {
            throw new LogicException('Koneksi production_api tidak menerima perintah tulis ini.');
        }

        return $this->client->delete($query, $this->prepareBindings($bindings));
    }
}
