<?php

namespace App\Imports;

use App\Exceptions\ImportException;
use Illuminate\Support\Collection;
use App\Models\KontakPimpinanPT;
use App\Models\PergururanTinggi;

/**
 * Import Kontak Pimpinan PT
 * 
 * Header columns expected:
 * - Nama Perguruan Tinggi, Nama Pimpinan, Kontak, Sudah Digroup, Status Update
 */
class KontakPimpinanPTImport extends BaseImport
{
    /**
     * Process individual row
     * 
     * @throws \Exception on validation or processing errors
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching
        $namaPT = $this->colString($row, ['Nama Perguruan Tinggi', 'nama_perguruan_tinggi', 'nama pt', 'pt', 'nama perguruan tinggi']);
        $namaPimpinan = $this->colString($row, ['Nama Pimpinan', 'nama_pimpinan', 'pimpinan', 'nama pimpinan']);
        $kontak = $this->colString($row, ['Kontak', 'kontak', 'no kontak', 'nomor']);
        $kontakHumasPic = $this->colString($row, ['Kontak Humas PIC', 'kontak_humas_pic', 'humas pic', 'Kontak Humas PT/PIC', 'kontak humas pic']);
        $sudahDiGroup = $this->colString($row, ['Group', 'group', 'Sudah Digroup', 'sudah_digroup', 'sudah_di_group', 'digroup']);
        
        // Parse date - supports formats like 02/12/2025, 2025-12-02, etc.
        $statusUpdate = $this->parseDate($this->col($row, ['Status Update', 'status_update', 'status', 'status update']));

        // Skip if empty or header row
        if (empty($namaPT) || 
            in_array(strtolower($namaPT), ['nama perguruan tinggi', 'nama_perguruan_tinggi', 'nama pt', 'pt'])) {
            return;
        }

        // Find or create Perguruan Tinggi
        $perguruanTinggi = PergururanTinggi::firstOrCreate(
            ['nama_pt' => $namaPT],
            [
                'kode_pt' => '-',
                'alamat_pt' => '-',
                'jenis_pt' => 'Tidak Diketahui',
                'jumlah_program_studi' => 0,
                'domisili' => '-',
                'provinsi' => '-',
            ]
        );

        // Normalize 'Sudah Digroup' value
        $normalizedGroup = strtolower(trim(str_replace(' ', '', $sudahDiGroup)));
        $isSudah = in_array($normalizedGroup, ['ada']);
        $sudahDiGroupValue = $isSudah ? 'Sudah' : 'Belum';

        // Create record
        KontakPimpinanPT::create([
            'perguruantinggiid' => $perguruanTinggi->id,
            'nama_pimpinan' => $namaPimpinan,
            'kontak' => $kontak,
            'kontak_humas_pic' => $kontakHumasPic,
            'sudah_di_group' => $sudahDiGroupValue,
            'status_update' => $statusUpdate,
        ]);
    }
}
