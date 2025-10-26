<?php

namespace App\Imports;

use App\Models\Panduan;
use Illuminate\Support\Collection;

/**
 * Import Panduan
 * 
 * Header columns from Export (must match):
 * - judul, deskripsi
 */
class PanduanImport extends BaseImport
{
    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching
        $judul = $this->colString($row, ['judul', 'Judul']);
        $deskripsi = $this->colString($row, ['deskripsi', 'Deskripsi']);

        // Validate required fields
        $this->validateRequired([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
        ], [
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
        ]);

        // Create record
        Panduan::create([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
        ]);
    }
}
