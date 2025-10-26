<?php

namespace App\Imports;

use App\Models\PengajuanAudiensi;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Import Pengajuan Audiensi
 * 
 * Header columns from Export (must match):
 * - No, Pengusul, Tanggal, Perihal, Deskripsi
 * - Pelaksanaan, Tempat Pertemuan, Link Meeting, Catatan
 */
class PengajuanImport extends BaseImport
{
    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching
        $pengusulName = $this->colString($row, ['pengusul', 'Pengusul', 'nama_pengusul', 'nama-pengusul']);
        $tanggalRaw = $this->col($row, ['tanggal', 'Tanggal']);
        $perihal = $this->colString($row, ['perihal', 'Perihal']);
        $deskripsi = $this->colString($row, ['deskripsi', 'Deskripsi']);
        $pelaksanaan = $this->colString($row, ['pelaksanaan', 'Pelaksanaan']);
        $tempatPertemuan = $this->colString($row, ['tempat_pertemuan', 'tempat-pertemuan', 'Tempat Pertemuan']);
        $linkMeeting = $this->colString($row, ['link_meeting', 'link-meeting', 'Link Meeting']);
        $catatan = $this->colString($row, ['catatan', 'Catatan', 'catatan_penolakkan', 'catatan-penolakkan']);
        $status = strtolower($this->colString($row, ['status', 'Status']));

        // Validate pengusul exists
        if ($pengusulName === '') {
            throw new \Exception('Nama Pengusul tidak boleh kosong');
        }

        $user = User::where('name', $pengusulName)->first();
        if (!$user) {
            throw new \Exception("User dengan nama '{$pengusulName}' tidak ditemukan");
        }

        // Validate and normalize status
        if ($status === '') {
            $status = 'approved';
        }
        if (!in_array($status, ['approved', 'pending', 'declined', 'canceled'])) {
            $status = 'approved';
        }

        // Validate and normalize pelaksanaan
        if ($pelaksanaan !== '' && !in_array(strtolower($pelaksanaan), ['daring', 'luring'])) {
            throw new \Exception("Pelaksanaan harus 'daring' atau 'luring', ditemukan: '{$pelaksanaan}'");
        }
        $pelaksanaan = strtolower($pelaksanaan);

        // Parse tanggal
        $tanggal = $this->parseDate($tanggalRaw);
        if (!$tanggal) {
            $tanggal = now()->format('Y-m-d H:i:s');
        } else {
            // Tambahkan waktu jika hanya tanggal
            if (strlen($tanggal) === 10) {
                $tanggal = $tanggal . ' 00:00:00';
            }
        }

        // Adjust tempat/link based on pelaksanaan
        if ($pelaksanaan === 'daring') {
            $tempatPertemuan = null;
        } elseif ($pelaksanaan === 'luring') {
            $linkMeeting = null;
        } else {
            // Jika pelaksanaan kosong, kosongkan keduanya
            $tempatPertemuan = null;
            $linkMeeting = null;
        }

        // Clear catatan if approved (sync with controller logic)
        if ($status === 'approved') {
            $catatan = null;
        }

        // Validate required fields
        $this->validateRequired([
            'perihal' => $perihal,
            'deskripsi' => $deskripsi,
        ], [
            'perihal' => 'Perihal',
            'deskripsi' => 'Deskripsi',
        ]);

        // Create record
        PengajuanAudiensi::create([
            'userid' => $user->id,
            'status' => $status,
            'tanggal' => $tanggal,
            'perihal' => $perihal,
            'deskripsi' => $deskripsi,
            'pelaksanaan' => $pelaksanaan ?: null,
            'tempat_pertemuan' => $tempatPertemuan ?: null,
            'link_meeting' => $linkMeeting ?: null,
            'catatan' => $catatan ?: null,
        ]);
    }
}
