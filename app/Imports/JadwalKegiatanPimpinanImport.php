<?php

namespace App\Imports;

use App\Models\JadwalKegiatanPimpinan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class JadwalKegiatanPimpinanImport extends BaseImport
{
    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract data with flexible column name matching
        $namaKegiatan = $this->colString($row, ['nama_kegiatan', 'nama-kegiatan', 'Nama Kegiatan']);
        $tanggalMulai = $this->colString($row, ['tanggal_mulai_acara', 'tanggal-mulai-acara', 'Tanggal Mulai Acara']);
        $jamMulai = $this->colString($row, ['jam_mulai_acara', 'jam-mulai-acara', 'Jam Mulai Acara']);
        $tanggalSelesai = $this->colString($row, ['tanggal_selesai_acara', 'tanggal-selesai-acara', 'Tanggal Selesai Acara']);
        $jamSelesai = $this->colString($row, ['jam_selesai_acara', 'jam-selesai-acara', 'Jam Selesai Acara']);
        $tempatKegiatan = $this->colString($row, ['tempat_kegiatan', 'tempat-kegiatan', 'Tempat Kegiatan']);
        $keterangan = $this->colString($row, ['keterangan', 'Keterangan']);

        // Validate required fields
        $this->validateRequired([
            'nama_kegiatan' => $namaKegiatan,
            'tanggal_mulai_acara' => $tanggalMulai,
            'jam_mulai_acara' => $jamMulai,
            'tempat_kegiatan' => $tempatKegiatan,
        ], [
            'nama_kegiatan' => 'Nama Kegiatan',
            'tanggal_mulai_acara' => 'Tanggal Mulai Acara',
            'jam_mulai_acara' => 'Jam Mulai Acara',
            'tempat_kegiatan' => 'Tempat Kegiatan',
        ]);

        // Merge date and time for datetime fields
        $tanggalMulaiAcara = $this->mergeDateAndTime($tanggalMulai, $jamMulai);
        $tanggalSelesaiAcara = $this->mergeDateAndTime($tanggalSelesai, $jamSelesai);

        // Create record
        JadwalKegiatanPimpinan::create([
            'userid' => $this->currentUserId,
            'nama_kegiatan' => $namaKegiatan,
            'tanggal_mulai_acara' => $tanggalMulaiAcara,
            'tanggal_selesai_acara' => $tanggalSelesaiAcara,
            'tempat_kegiatan' => $tempatKegiatan,
            'keterangan' => $keterangan ?: null,
        ]);
    }

    /**
     * Merge date and time into single datetime
     */
    protected function mergeDateAndTime($date, $time)
    {
        if (empty($date)) {
            return null;
        }

        $parsedDate = $this->parseDate($date);
        if (!$parsedDate) {
            return null;
        }

        // If no time provided, use 00:00
        if (empty($time)) {
            return $parsedDate . ' 00:00:00';
        }

        // Parse time (support formats: HH:mm, H:mm, HH:mm:ss)
        $timeString = trim($time);
        if (preg_match('/^(\d{1,2}):(\d{2})(:(\d{2}))?$/', $timeString, $matches)) {
            $hour = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $minute = $matches[2];
            $second = $matches[4] ?? '00';
            
            return $parsedDate . " {$hour}:{$minute}:{$second}";
        }

        // If time format is invalid, use 00:00
        return $parsedDate . ' 00:00:00';
    }

    /**
     * Parse date from various formats
     */
    protected function parseDate(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If already a Carbon instance
        if ($value instanceof Carbon) {
            return $value->format('Y-m-d');
        }

        // Try to parse from Excel serial number
        if (is_numeric($value)) {
            try {
                return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->format('Y-m-d');
            } catch (\Exception $e) {
                // If failed, continue to other formats
            }
        }

        // Try various date formats
        $formats = [
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'd-m-Y H:i',
            'd/m/Y H:i',
            'd-m-Y H:i:s',
            'd/m/Y H:i:s',
            'Y-m-d H:i:s',
            'Y-m-d H:i',
        ];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (\Exception $e) {
                continue;
            }
        }

        // Last attempt: use Carbon parse
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}

