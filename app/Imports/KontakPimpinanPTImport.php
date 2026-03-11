<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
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
        \Log::debug('Processing row', ['row_number' => $this->currentRow, 'data' => $row->toArray()]);
        
        // Extract data with flexible column name matching
        $namaPT = $this->colString($row, ['Nama Perguruan Tinggi', 'nama_perguruan_tinggi', 'nama pt', 'pt']);
        $namaPimpinan = $this->colString($row, ['Nama Pimpinan', 'nama_pimpinan', 'pimpinan']);
        $kontak = $this->colString($row, ['Kontak', 'kontak', 'no kontak', 'nomor']);
        $sudahDiGroup = $this->colString($row, ['Sudah Digroup', 'sudah_digroup', 'sudah_di_group', 'digroup', 'Group', 'group']);
        $statusUpdate = $this->colString($row, ['Status Update', 'status_update', 'status']);

        \Log::debug('Extracted data', [
            'nama_pt' => $namaPT,
            'nama_pimpinan' => $namaPimpinan,
            'kontak' => $kontak
        ]);

        // Validate required fields
        // $this->validateRequired([
        //     'nama_pt' => $namaPT,
        //     'nama_pimpinan' => $namaPimpinan,
        //     'kontak' => $kontak,
        // ], [
        //     'nama_pt' => 'Nama Perguruan Tinggi',
        //     'nama_pimpinan' => 'Nama Pimpinan',
        //     'kontak' => 'Kontak',
        // ]);

        // Find Perguruan Tinggi
        $perguruanTinggi = PergururanTinggi::where('nama_pt', $namaPT)->firstOrCreate([
            'nama_pt' => $namaPT,
        ], [
            'kode_pt' => '-',
            'alamat_pt' => '-',
            'jenis_pt' => 'Tidak Diketahui',
            'jumlah_program_studi' => 0,
            'domisili' => '-',
            'provinsi' => '-',
        ]);

        \Log::debug('Perguruan Tinggi found or created', ['id' => $perguruanTinggi->id, 'nama_pt' => $perguruanTinggi->nama_pt]);

        if (!$perguruanTinggi) {
            throw new \Exception("Perguruan Tinggi dengan nama '{$namaPT}' tidak ditemukan. Pastikan data PT sudah ada di database.");
        }

        // Normalize 'Sudah Digroup' value
        $normalizedGroup = strtolower(trim(str_replace(' ', '', $sudahDiGroup)));
        $isSudah = in_array($normalizedGroup, ['ada']);
        $sudahDiGroupValue = $isSudah ? 'Sudah' : 'Belum';

        // Create or update record
        $result = KontakPimpinanPT::updateOrCreate(
            [
                'perguruantinggiid' => $perguruanTinggi->id,
            ],
            [
                'nama_pimpinan' => $namaPimpinan,
                'kontak' => $kontak,
                'sudah_di_group' => $sudahDiGroupValue,
            ]
        );
        
        \Log::debug('Row processed successfully', ['id' => $result->id, 'sudah_di_group' => $sudahDiGroupValue]);
    }
}
