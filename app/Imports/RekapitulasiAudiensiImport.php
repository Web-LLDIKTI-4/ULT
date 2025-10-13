<?php

namespace App\Imports;

use App\Models\RekapitulasiAudiensi;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class RekapitulasiAudiensiImport implements ToCollection, WithHeadingRow
{
    protected int $currentUserId;

    protected array $errors = [];

    public int $importedCount = 0;

    public function __construct(int $currentUserId = 0, array $extraFileDirs = [])
    {
        $this->currentUserId = $currentUserId;
    }

    protected function col($row, array $keys): mixed
    {
        foreach ($keys as $k) {
            if (isset($row[$k])) {
                return $row[$k];
            }
        }

        return null;
    }

    public function collection(Collection $rows)
    {
        $rowNumber = 1;
        foreach ($rows as $row) {
            $rowNumber++;
            if ($row->filter(fn ($v) => ! is_null($v) && $v !== '')->isEmpty()) {
                continue;
            }
            try {
                $userId = null;
                $userName = trim((string) $this->col($row, ['user_name', 'Nama Sekretaris', 'nama_sekretaris']));
                if ($userName !== '') {
                    $user = User::where('name', $userName)->first();
                    if ($user) {
                        $userId = $user->id;
                    } else {
                        $this->errors[] = "Baris {$rowNumber}: User dengan nama '{$userName}' tidak ditemukan. Data tidak diimport.";
                        // \Log::error("Import RekapitulasiAudiensi: User tidak ditemukan pada baris {$rowNumber} dengan nama '{$userName}'");

                        continue;
                    }
                } else {
                    $this->errors[] = "Baris {$rowNumber}: Nama Sekretaris wajib diisi. Data tidak diimport.";
                    // \Log::error("Import RekapitulasiAudiensi: Nama Sekretaris kosong pada baris {$rowNumber}");

                    continue;
                }
                $namaTamu = trim((string) $this->col($row, ['nama_tamu', 'Nama Tamu']));
                $asalTamu = trim((string) $this->col($row, ['asal_tamu', 'Asal Tamu']));
                $kontak = trim((string) $this->col($row, ['kontak', 'Kontak']));
                $tanggalAudiensiRaw = $this->col($row, ['tanggal_audiensi', 'Tanggal Audiensi']);
                try {
                    $tanggalAudiensi = $tanggalAudiensiRaw ? \Carbon\Carbon::parse($tanggalAudiensiRaw)->format('Y-m-d') : null;
                } catch (\Exception $e) {
                    $tanggalAudiensi = null;
                    $this->errors[] = "Baris {$rowNumber}: Format tanggal tidak valid: '{$tanggalAudiensiRaw}'";
                    // \Log::error("Import RekapitulasiAudiensi: Format tanggal tidak valid pada baris {$rowNumber}: '{$tanggalAudiensiRaw}'");
                }
                $hasil = trim((string) $this->col($row, ['hasil', 'Hasil']));
                $catatan = trim((string) $this->col($row, ['catatan', 'Catatan']));

                $requiredMissing = [];
                if ($namaTamu === '') {
                    $requiredMissing[] = 'Nama Tamu';
                }
                if ($asalTamu === '') {
                    $requiredMissing[] = 'Asal Tamu';
                }
                if ($kontak === '') {
                    $requiredMissing[] = 'Kontak';
                }
                if ($tanggalAudiensi === null) {
                    $requiredMissing[] = 'Tanggal Audiensi';
                }
                if ($hasil === '') {
                    $requiredMissing[] = 'Hasil';
                }
                if ($requiredMissing) {
                    $this->errors[] = "Baris {$rowNumber}: Kolom wajib tidak boleh kosong: ".implode(', ', $requiredMissing);
                    // \Log::error("Import RekapitulasiAudiensi: Baris {$rowNumber} kolom wajib kosong: ".implode(', ', $requiredMissing));

                    continue;
                }

                if ($userId) {
                    RekapitulasiAudiensi::create([
                        'userid' => $userId,
                        'nama_tamu' => $namaTamu,
                        'asal_tamu' => $asalTamu,
                        'kontak' => $kontak,
                        'tanggal_audiensi' => $tanggalAudiensi,
                        'hasil' => $hasil,
                        'catatan' => $catatan,
                    ]);
                    $this->importedCount++;
                }
            } catch (\Throwable $e) {
                $this->errors[] = "Baris {$rowNumber}: ".$e->getMessage();
                // \Log::error("Import RekapitulasiAudiensi Exception pada baris {$rowNumber}: ".$e->getMessage(), ['row' => $row]);
            }
        }
        if ($this->errors) {
            // \Log::error('Import RekapitulasiAudiensi gagal:', $this->errors);
            throw new \Exception("Terjadi kesalahan import:\n".implode("\n", $this->errors));
        }
    }
}
