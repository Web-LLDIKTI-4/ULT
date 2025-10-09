<?php
namespace App\Imports;

use App\Models\PengajuanAudiensi;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PengajuanImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    /**
     * NOTE potential masalah sebelumnya:
     * - 'catatan' di-set walau status paksa 'approved' (di controller, catatan diset null ketika approved) -> disesuaikan: jika approved paksa null.
     * - Tanggal bisa berupa serial Excel numeric -> sekarang diparse.
     * - Jika kolom 'status' ada di file import, kita hormati (approved/pending/declined) selain itu fallback approved.
     */
    public function model(array $row)
    {
        // Aliases fallback nama pengusul
        $pengusulName = $row['pengusul']
            ?? $row['nama_pengusul']
            ?? null;
        if (!$pengusulName) return null; // skip baris tanpa pengusul

        $user = User::where('name', $pengusulName)->first();
        if (!$user) return null; // skip bila user tidak ditemukan

        // Status optional dari file
        $status = strtolower($row['status'] ?? 'approved');
        if (!in_array($status, ['approved','pending','declined','canceled'])) {
            $status = 'approved';
        }

        $pelaksanaan = $row['pelaksanaan'] ?? null; // daring / luring
        if ($pelaksanaan && !in_array($pelaksanaan, ['daring','luring'])) {
            $pelaksanaan = null; // invalid value
        }

        // Tanggal: bisa ISO string atau serial number excel
        $rawTanggal = $row['tanggal'] ?? null;
        if (is_numeric($rawTanggal)) {
            try { $parsedTanggal = ExcelDate::excelToDateTimeObject($rawTanggal)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { $parsedTanggal = now(); }
        } else {
            $parsedTanggal = $rawTanggal ? date('Y-m-d H:i:s', strtotime($rawTanggal)) : now();
        }

        $tempat = $row['tempat_pertemuan'] ?? null;
        $link   = $row['link_meeting'] ?? null;
        if ($pelaksanaan === 'daring') {
            $tempat = null;
        } elseif ($pelaksanaan === 'luring') {
            $link = null;
        } else {
            $tempat = null; $link = null;
        }

        $catatan = $row['catatan']
            ?? $row['catatan_penolakkan']
            ?? null;
        if ($status === 'approved') { // sinkron dengan controller (catatan dibersihkan jika approved)
            $catatan = null;
        }

        return new PengajuanAudiensi([
            'userid' => $user->id,
            'status' => $status,
            'tanggal' => $parsedTanggal,
            'perihal' => $row['perihal'] ?? '-',
            'deskripsi' => $row['deskripsi'] ?? '-',
            'pelaksanaan' => $pelaksanaan,
            'tempat_pertemuan' => $tempat,
            'link_meeting' => $link,
            'catatan' => $catatan,
        ]);
    }

    public function headingRow(): int { return 1; }
}
