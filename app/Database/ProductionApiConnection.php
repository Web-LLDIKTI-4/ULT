<?php

namespace App\Database;

use App\Services\ProductionApiClient;
use Illuminate\Database\MySqlConnection;
use LogicException;

/** Koneksi baca-saja: query SELECT dijalankan di database production lewat API. */
class ProductionApiConnection extends MySqlConnection
{
    public function __construct(private ProductionApiClient $client, array $config)
    {
        parent::__construct(
            fn () => throw new LogicException('Koneksi production_api hanya untuk membaca data.'),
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
}
