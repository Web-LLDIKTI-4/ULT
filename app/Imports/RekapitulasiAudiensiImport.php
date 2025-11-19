<?php

namespace App\Imports;

use App\Models\RekapitulasiAudiensi;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Import Rekapitulasi Audiensi
 * 
 * Header columns from Export (must match):
 * - No., Nama Sekretaris, Nama Tamu, Asal Tamu
 * - Kontak, Tanggal Audiensi, Hasil, Catatan
 */
class RekapitulasiAudiensiImport extends BaseImport
{
    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching
        $userNameRaw = $this->colString($row, ['user_name', 'Nama Sekretaris', 'nama_sekretaris', 'nama-sekretaris']);
        $namaTamu = $this->colString($row, ['nama_tamu', 'nama-tamu', 'Nama Tamu']);
        $asalTamu = $this->colString($row, ['asal_tamu', 'asal-tamu', 'Asal Tamu']);
        $kontak = $this->colString($row, ['kontak', 'Kontak']);
        $tanggalAudiensiRaw = $this->col($row, ['tanggal_audiensi', 'tanggal-audiensi', 'Tanggal Audiensi']);
        $perihal = $this->colString($row, ['perihal', 'Perihal']);
        $catatan = $this->colString($row, ['catatan', 'Catatan']);

        // Validate user exists
        if ($userNameRaw === '') {
            throw new \Exception('Nama Sekretaris tidak boleh kosong');
        }

        $user = User::where('name', $userNameRaw)->first();
        if (!$user) {
            throw new \Exception("User dengan nama '{$userNameRaw}' tidak ditemukan");
        }

        // Parse tanggal
        $tanggalAudiensi = $this->parseDate($tanggalAudiensiRaw);
        if (!$tanggalAudiensi) {
            throw new \Exception("Format tanggal tidak valid: '{$tanggalAudiensiRaw}'");
        }

        // Validate required fields
        $this->validateRequired([
            'nama_tamu' => $namaTamu,
            'asal_tamu' => $asalTamu,
            'kontak' => $kontak,
            'perihal' =>  $perihal,
        ], [
            'nama_tamu' => 'Nama Tamu',
            'asal_tamu' => 'Asal Tamu',
            'kontak' => 'Kontak',
            'perihal' => 'Perihal',
        ]);

        // Create record
        RekapitulasiAudiensi::create([
            'userid' => $user->id,
            'nama_tamu' => $namaTamu,
            'asal_tamu' => $asalTamu,
            'kontak' => $kontak,
            'tanggal_audiensi' => $tanggalAudiensi,
            'perihal' =>  $perihal,
            'catatan' => $catatan ?: null,
        ]);
    }
}
