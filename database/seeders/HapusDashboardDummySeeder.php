<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Hapus semua data contoh dari DashboardDummySeeder. Data asli tidak tersentuh. */
class HapusDashboardDummySeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info(DashboardDummySeeder::hapus().' data contoh dihapus.');
    }
}
