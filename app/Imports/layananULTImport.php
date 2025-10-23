<?php

namespace App\Imports;

use App\Models\JenisLayanan;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\LayananULT;
use App\Models\LayananUltFilePenyelesaian;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TandaTerima;
use App\Models\TimKerja;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class layananULTImport implements ToCollection, WithHeadingRow
{
    protected int $currentUserId;

    protected array $errors = [];

    public int $importedCount = 0;

    protected array $extraFileDirs = []; // additional source directories for bukti files

    protected array $fileIndex = []; // mapping normalized filename => full path

    protected bool $fileIndexBuilt = false;

    public function __construct(int $currentUserId, array $extraFileDirs = [])
    {
        $this->currentUserId = $currentUserId;
        // Normalisasi path (pastikan trailing slash dihilangkan)
        $this->extraFileDirs = array_values(array_filter(array_map(function ($p) {
            $p = rtrim((string) $p, '\\/ ');

            return is_dir($p) ? $p : null;
        }, $extraFileDirs)));
    }

    // Helper ambil nilai dengan beberapa kemungkinan nama kolom (underscore / dash / variasi)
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
        // Bangun indeks file sekali (rekursif) agar pencarian nama file lebih toleran (case-insensitive, trim, spasi dirapikan)
        $this->buildFileIndex();
        $rowNumber = 1; // heading = baris 1
        foreach ($rows as $row) {
            $rowNumber++;
            if ($row->filter(fn ($v) => ! is_null($v) && $v !== '')->isEmpty()) {
                continue;
            } // skip baris kosong
            try {
                $pegawaiName = trim((string) $this->col($row, ['pegawai', 'nama_pegawai', 'nama-pegawai', 'Pegawai']));
                $jenisLayananName = trim((string) $this->col($row, ['jenis_layanan', 'jenis-layanan', 'Jenis Layanan']));
                $kategoriName = trim((string) $this->col($row, ['kategori_tamu', 'kategori-tamu', 'Kategori Tamu']));
                $klasifikasiName = trim((string) $this->col($row, ['klasifikasi_layanan', 'klasifikasi-layanan', 'Klasifikasi Layanan']));
                $statusPengName = trim((string) $this->col($row, ['status_pengaduan', 'status-pengaduan', 'Status Pengaduan']));
                $statusTLName = trim((string) $this->col($row, ['status_tindak_lanjut', 'status-tindak-lanjut', 'Status Tindak Lanjut']));
                $timKerjaName = trim((string) $this->col($row, ['tim_kerja', 'pic_tim_kerja', 'pic-tim-kerja', 'Tim Kerja']));
                $tanggalMasukRaw = $this->col($row, ['tanggal', 'tanggal_masuk', 'tanggal-masuk', 'Tanggal']);
                $nama = $this->col($row, ['nama_tamu', 'nama-tamu', 'Nama Tamu', 'nama']);
                $asal = $this->col($row, ['asal_tamu', 'asal-tamu', 'Asal Tamu', 'asal', 'nama_instansi', 'nama-instansi']);
                $deskripsiLayanan = $this->col($row, ['deskripsi_layanan', 'deskripsi-layanan', 'Deskripsi Layanan']);
                $deskripsiPeng = $this->col($row, ['deskripsi_pengaduan', 'deskripsi-pengaduan', 'Deskripsi Pengaduan']);
                $tglTutupRaw = $this->col($row, ['tanggal_penyelesaian_pengaduan', 'tanggal-penyelesaian-pengaduan', 'Tanggal Penyelesaian Pengaduan']);
                $deskripsiTL = $this->col($row, ['deskripsi_tindak_lanjut', 'deskripsi-tindak-lanjut', 'Deskripsi Tindak Lanjut']);
                $buktiFlagRaw = $this->col($row, ['bukti_dokumen', 'bukti-dokumen', 'Bukti Dokumen']);
                $fileListRaw = $this->col($row, ['file_penyelesaian_pengaduan', 'daftar_nama_file_bukti', 'daftar-nama-file-bukti', 'File Penyelesaian Pengaduan']);
                $ajukanBerkasRaw = $this->col($row, ['ajukan_berkas', 'ajukan-berkas', 'Ajukan Berkas']);
                $namaBerkas = $this->col($row, ['nama_berkas', 'nama-berkas', 'Nama Berkas']);
                $jumlahBerkas = $this->col($row, ['jumlah_berkas', 'jumlah-berkas', 'Jumlah Berkas']);
                $lampiran = $this->col($row, ['lampiran', 'Lampiran']);
                $kelengkapan = $this->col($row, ['kelengkapan', 'Kelengkapan']);
                $kekurangan = $this->col($row, ['kekurangan_berkas', 'kekurangan-berkas', 'Kekurangan Berkas']);
                $statusPenerimaanBerkas = $this->col($row, ['status_penerimaan_berkas', 'status-penerimaan-berkas', 'Status Penerimaan Berkas']);
                $tanggalDiterimaRaw = $this->col($row, ['tanggal_berkas_diterima', 'tanggal-berkas-diterima', 'Tanggal Berkas Diterima']);

                // REQUIRED minimal (sesuai kebutuhan aplikasi)
                $requiredMissing = [];
                if ($jenisLayananName === '') {
                    $requiredMissing[] = 'Jenis Layanan';
                }
                if ($kategoriName === '') {
                    $requiredMissing[] = 'Kategori Tamu';
                }
                if ($klasifikasiName === '') {
                    $requiredMissing[] = 'Klasifikasi Layanan';
                }
                if ($timKerjaName === '') {
                    $requiredMissing[] = 'Tim Kerja';
                }
                if ($nama === null || $nama === '') {
                    $requiredMissing[] = 'Nama Tamu';
                }
                if ($asal === null || $asal === '') {
                    $requiredMissing[] = 'Asal Tamu';
                }
                if ($requiredMissing) {
                    $this->errors[] = "Baris {$rowNumber}: Kolom wajib tidak boleh kosong: ".implode(', ', $requiredMissing);

                    continue;
                }

                $userId = $this->currentUserId;
                if ($pegawaiName !== '') {
                    $user = User::where('name', $pegawaiName)->first();
                    if (! $user) {
                        $this->errors[] = "Baris {$rowNumber}: Nama Pegawai '{$pegawaiName}' tidak ditemukan.";

                        continue;
                    }
                    $userId = $user->id;
                }

                $jenisLayanan = JenisLayanan::firstOrCreate(['nama_layanan' => $jenisLayananName]);
                $kategori = KategoriTamu::firstOrCreate(['nama_kategori' => $kategoriName]);

                // Handle multiple klasifikasi layanan (separated by comma)
                $klasifikasiIds = [];
                $klasifikasiNames = array_filter(array_map('trim', explode(',', $klasifikasiName)));
                foreach ($klasifikasiNames as $kName) {
                    if ($kName !== '') {
                        $klasifikasi = KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $kName]);
                        $klasifikasiIds[] = $klasifikasi->id;
                    }
                }

                // Handle multiple tim kerja (separated by comma)
                $timKerjaIds = [];
                $timKerjaNames = array_filter(array_map('trim', explode(',', $timKerjaName)));
                foreach ($timKerjaNames as $tName) {
                    if ($tName !== '') {
                        $timKerja = TimKerja::firstOrCreate(['nama_tim' => $tName]);
                        $timKerjaIds[] = $timKerja->id;
                    }
                }

                // Status pengaduan dan tindak lanjut (optional untuk non-pengaduan)
                $statusPeng = null;
                $statusTL = null;
                if ($statusPengName !== '') {
                    $statusPeng = StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => $statusPengName]);
                }
                if ($statusTLName !== '') {
                    $statusTL = StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => $statusTLName]);
                }

                $tanggalMasuk = $this->parseDate($tanggalMasukRaw) ?: now()->format('Y-m-d');
                $tglTutup = $this->parseDate($tglTutupRaw);

                $buktiFlag = strtoupper(trim((string) ($buktiFlagRaw ?? '')));
                if ($buktiFlag === '') {
                    $buktiFlag = 'TIDAK';
                }
                if (! in_array($buktiFlag, ['ADA', 'TIDAK'])) {
                    $this->errors[] = "Baris {$rowNumber}: Nilai 'Bukti Dokumen' tidak valid (ADA/TIDAK).";

                    continue;
                }

                $ajukanBerkas = strtoupper(trim((string) ($ajukanBerkasRaw ?? '')));
                if ($ajukanBerkas === '') {
                    $ajukanBerkas = 'TIDAK';
                }
                if (! in_array($ajukanBerkas, ['YA', 'TIDAK'])) {
                    $this->errors[] = "Baris {$rowNumber}: Nilai 'Ajukan Berkas' tidak valid (YA/TIDAK).";

                    continue;
                }

                // Jika flag ADA tapi list file kosong -> error
                if ($buktiFlag === 'ADA' && (empty($fileListRaw))) {
                    $this->errors[] = "Baris {$rowNumber}: Bukti Dokumen = ADA tetapi 'Daftar Nama File Bukti' kosong.";

                    continue;
                }

                $layananULT = LayananULT::create([
                    'userid' => $userId,
                    'jenislayananid' => $jenisLayanan->id,
                    'kategoritamuid' => $kategori->id,
                    'nama' => $nama,
                    'asal' => $asal, // menggunakan asal
                    'tanggal' => $tanggalMasuk,
                    'deskripsi_layanan' => $deskripsiLayanan ?: null,
                    'statustindaklanjutid' => $statusTL ? $statusTL->id : null,
                    'deskripsi_tindaklanjut' => $deskripsiTL ?: null,
                    'statuspengaduanid' => $statusPeng ? $statusPeng->id : null,
                    'deskripsi_pengaduan' => $deskripsiPeng ?: null,
                    'tanggal_penyelesaian_pengaduan' => $tglTutup,
                    'dokumen' => $ajukanBerkas,
                    'status_penerimaan_berkas' => $statusPenerimaanBerkas ?: null,
                    'tanggal_diterima' => $this->parseDate($tanggalDiterimaRaw),
                ]);

                // Attach klasifikasi layanan (many-to-many)
                if (! empty($klasifikasiIds)) {
                    $layananULT->klasifikasi_layanan()->attach($klasifikasiIds);
                }

                // Attach tim kerja (many-to-many)
                if (! empty($timKerjaIds)) {
                    $layananULT->tim_kerja()->attach($timKerjaIds);
                }

                $this->importedCount++;

                // Create tanda terima if ajukan berkas = YA (sinkron dengan data di layanan_ult)
                if ($ajukanBerkas === 'YA' && ($namaBerkas || $jumlahBerkas)) {
                    TandaTerima::create([
                        'layananultid' => $layananULT->id,
                        'nama_berkas' => $namaBerkas,
                        'jumlah_berkas' => $jumlahBerkas,
                        'lampiran' => $lampiran,
                        'kelengkapan' => $kelengkapan,
                        'kekurangan' => $kekurangan,
                    ]);
                }

                // File bukti tindak lanjut
                if (! empty($fileListRaw)) {
                    $names = array_filter(array_map('trim', preg_split('/[;,]+/', (string) $fileListRaw)));
                    $foundCount = 0;
                    foreach ($names as $fnOriginal) {
                        if ($fnOriginal === '') {
                            continue;
                        }
                        $fn = $this->sanitizeListedFileName($fnOriginal);
                        if ($fn === '') {
                            continue;
                        }
                        $normalized = $this->normalizeFileName($fn);
                        $source = $this->fileIndex[$normalized] ?? null;

                        // Jika tidak ketemu, coba fallback hapus spasi ganda & karakter kutip
                        if (! $source) {
                            $alt = $this->normalizeFileName(str_replace(['"', "'"], '', preg_replace('/\s+/', ' ', $fn)));
                            if (isset($this->fileIndex[$alt])) {
                                $source = $this->fileIndex[$alt];
                                $normalized = $alt;
                            }
                        }

                        if (! $source) {
                            // Cari sugesti mirip (berbagi prefix)
                            $suggest = [];
                            foreach ($this->fileIndex as $k => $p) {
                                if (str_contains($k, substr($normalized, 0, min(3, strlen($normalized))))) {
                                    $suggest[] = $k;
                                    if (count($suggest) >= 3) {
                                        break;
                                    }
                                }
                            }
                            $msg = "Baris {$rowNumber}: File '{$fnOriginal}' tidak ditemukan.";
                            if ($suggest) {
                                $msg .= ' Contoh nama tersedia: '.implode(', ', $suggest);
                            }
                            $this->errors[] = $msg;

                            continue;
                        }

                        // Perbaikan: hanya anggap sudah di target jika benar berada di storage public resmi
                        $publicStoragePath1 = storage_path('app/public/dokumen-penyelesaian-pengaduan');
                        $publicStoragePath2 = public_path('storage/dokumen-penyelesaian-pengaduan');
                        $isAlreadyInTarget = str_starts_with($source, $publicStoragePath1) || str_starts_with($source, $publicStoragePath2);

                        // Gunakan nama asli file tanpa generate random
                        $finalName = basename($source);
                        if (! $isAlreadyInTarget) {
                            $dirTarget = 'dokumen-penyelesaian-pengaduan';
                            if (! Storage::disk('public')->exists($dirTarget)) {
                                Storage::disk('public')->makeDirectory($dirTarget);
                            }
                            $target = $dirTarget.'/'.$finalName;
                            try {
                                Storage::disk('public')->put($target, file_get_contents($source));
                            } catch (\Throwable $fe) {
                                $this->errors[] = "Baris {$rowNumber}: Gagal salin file '{$fnOriginal}' => ".$fe->getMessage();

                                continue;
                            }
                        }

                        $exists = LayananUltFilePenyelesaian::where('layananultid', $layananULT->id)->where('nama_file', $fnOriginal)->exists();
                        if (! $exists) {
                            LayananUltFilePenyelesaian::create([
                                'layananultid' => $layananULT->id,
                                'nama_file' => $fnOriginal,
                                'path_file' => $isAlreadyInTarget ? substr($source, strlen(storage_path('app/public/'))) : $target,
                                'ukuran_file' => filesize($source),
                                'tipe_file' => mime_content_type($source) ?: 'application/octet-stream',
                            ]);
                        }
                        $foundCount++;
                    }
                    if ($buktiFlag === 'ADA' && $foundCount === 0) {
                        $this->errors[] = "Baris {$rowNumber}: Semua file bukti gagal / tidak ditemukan.";
                    }
                }
            } catch (\Throwable $e) {
                $this->errors[] = "Baris {$rowNumber}: ".$e->getMessage();
            }
        }
        if ($this->errors) {
            throw new \Exception("Terjadi kesalahan import:\n".implode("\n", $this->errors));
        }
    }

    protected function buildFileIndex(): void
    {
        if ($this->fileIndexBuilt) {
            return;
        }
        $dirs = array_merge($this->extraFileDirs, [
            storage_path('app/import_bukti'),
            storage_path('app/public/dokumen-penyelesaian-pengaduan'),
            public_path('storage/dokumen-penyelesaian-pengaduan'),
        ]);
        $seen = [];
        foreach ($dirs as $d) {
            if (! $d || ! is_dir($d)) {
                continue;
            }
            $real = realpath($d);
            if (! $real || isset($seen[$real])) {
                continue;
            }
            $seen[$real] = true;
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($real, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if ($file->isDir()) {
                    continue;
                }
                $name = basename($file->getFilename());
                $norm = $this->normalizeFileName($name);
                if ($norm === '') {
                    continue;
                }
                // Simpan hanya pertama kali (prioritas direktori awal urutan)
                if (! isset($this->fileIndex[$norm])) {
                    $this->fileIndex[$norm] = $file->getPathname();
                }
            }
        }
        $this->fileIndexBuilt = true;
    }

    protected function normalizeFileName(string $name): string
    {
        $n = trim($name);
        $n = preg_replace('/\s+/', ' ', $n);

        return mb_strtolower($n);
    }

    protected function sanitizeListedFileName(string $name): string
    {
        // Hilangkan kutip & karakter kontrol
        $n = trim($name, " \t\n\r\0\x0B\"' ");
        $n = preg_replace('/\s+/', ' ', $n);

        return $n;
    }

    protected function parseDate($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        try {
            if (is_numeric($value)) {
                try {
                    $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                    if ($dt) {
                        return $dt->format('Y-m-d');
                    }
                } catch (\Throwable) {
                }
                try {
                    return Carbon::createFromTimestamp((int) $value)->format('Y-m-d');
                } catch (\Throwable) {
                }
            }
            $v = trim((string) $value);
            if ($v === '') {
                return null;
            }
            foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'm/d/Y', 'd M Y', 'd M y', 'Y-m-d H:i:s'] as $fmt) {
                try {
                    return Carbon::createFromFormat($fmt, $v)->format('Y-m-d');
                } catch (\Throwable) {
                }
            }

            return Carbon::parse($v)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
