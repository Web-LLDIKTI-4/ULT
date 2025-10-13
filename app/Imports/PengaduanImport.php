<?php

namespace App\Imports;

use App\Models\Pengaduan;
use App\Models\PlatformPengaduan;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use App\Models\BuktiTindakLanjut;
use App\Models\PengaduanFilePenyelesaian;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PengaduanImport implements ToCollection, WithHeadingRow
{
    protected int $currentUserId;
    protected array $errors = [];
    public int $importedCount = 0;
    protected array $extraFileDirs = []; // new: additional source directories for bukti files
    protected array $fileIndex = []; // mapping normalized filename => full path
    protected bool $fileIndexBuilt = false;

    public function __construct(int $currentUserId, array $extraFileDirs = [])
    {
        $this->currentUserId = $currentUserId;
        // Normalisasi path (pastikan trailing slash dihilangkan)
        $this->extraFileDirs = array_values(array_filter(array_map(function($p){
            $p = rtrim((string)$p, "\\/ ");
            return is_dir($p) ? $p : null;
        }, $extraFileDirs)));
    }

    // Helper ambil nilai dengan beberapa kemungkinan nama kolom (underscore / dash / variasi)
    protected function col($row, array $keys): mixed
    {
        foreach ($keys as $k) {
            if (isset($row[$k])) return $row[$k];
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
            if ($row->filter(fn($v)=> !is_null($v) && $v !== '')->isEmpty()) continue; // skip baris kosong
            try {
                $platformName    = trim((string)$this->col($row, ['platform','Platform']));
                $kategoriName    = trim((string)$this->col($row, ['kategori_tamu','kategori-tamu','Kategori Tamu']));
                $klasifikasiName = trim((string)$this->col($row, ['klasifikasi_layanan','klasifikasi-layanan','Klasifikasi Layanan']));
                $statusPengName  = trim((string)$this->col($row, ['status_pengaduan','status-pengaduan','Status Pengaduan']));
                $statusTLName    = trim((string)$this->col($row, ['status_tindak_lanjut','status-tindak-lanjut','Status Tindak Lanjut']));
                $timKerjaName    = trim((string)$this->col($row, ['pic_tim_kerja','pic-tim-kerja','PIC Tim Kerja','tim_kerja']));
                $pegawaiName     = trim((string)$this->col($row, ['nama_pegawai','nama-pegawai','Nama Pegawai']));
                $identitasPelapor= $this->col($row, ['identitas_pelapor','identitas-pelapor','Identitas Pelapor']);
                $namaInstansi    = $this->col($row, ['asal','Asal','nama_instansi','nama-instansi','Nama Instansi']);
                $nomorAgenda     = $this->col($row, ['nomor_agenda','nomor-agenda','Nomor Agenda']);
                $deskripsiTL     = $this->col($row, ['deskripsi_tindak_lanjut','deskripsi-tindak-lanjut','Deskripsi Tindak Lanjut']);
                $deskripsiPeng   = $this->col($row, ['deskripsi_pengaduan','deskripsi-pengaduan','Deskripsi Pengaduan']);
                $buktiFlagRaw    = $this->col($row, ['bukti_dokumen_tindak_lanjut','bukti-dokumen-tindak-lanjut','Bukti Dokumen Tindak Lanjut','bukti_dokumen','bukti-dokumen']);
                $fileListRaw     = $this->col($row, ['daftar_nama_file_tindak_lanjut','daftar-nama-file-tindak-lanjut','Daftar Nama File Tindak Lanjut','daftar_nama_file_bukti','daftar-nama-file-bukti']);
                $filePenyelesaianRaw = $this->col($row, ['daftar_nama_file_penyelesaian_pengaduan','daftar-nama-file-penyelesaian-pengaduan','Daftar Nama File Penyelesaian Pengaduan']);
                $tglPengRaw      = $this->col($row, ['tanggal_pengaduan','tanggal-pengaduan','Tanggal Pengaduan']);
                $tglTutupRaw     = $this->col($row, [
                    'tanggal_penyelesaian_pengaduan','tanggal-penyelesaian-pengaduan','Tanggal Penyelesaian Pengaduan'
                ]);
                $tglTLRaw        = $this->col($row, ['tanggal_tindak_lanjut','tanggal-tindak-lanjut','Tanggal Tindak Lanjut']);

                // REQUIRED minimal (sesuai kebutuhan aplikasi)
                $requiredMissing = [];
                if ($platformName === '') $requiredMissing[] = 'Platform';
                if ($kategoriName === '') $requiredMissing[] = 'Kategori Tamu';
                if ($klasifikasiName === '') $requiredMissing[] = 'Klasifikasi Layanan';
                if ($statusPengName === '') $requiredMissing[] = 'Status Pengaduan';
                if ($statusTLName === '') $requiredMissing[] = 'Status Tindak Lanjut';
                if ($timKerjaName === '') $requiredMissing[] = 'PIC Tim Kerja';
                if ($deskripsiPeng === null || $deskripsiPeng === '') $requiredMissing[] = 'Deskripsi Pengaduan';
                if ($requiredMissing) { $this->errors[] = "Baris {$rowNumber}: Kolom wajib tidak boleh kosong: " . implode(', ', $requiredMissing); continue; }

                $userId = $this->currentUserId;
                if ($pegawaiName !== '') {
                    $user = User::where('name', $pegawaiName)->first();
                    if (!$user) { $this->errors[] = "Baris {$rowNumber}: Nama Pegawai '{$pegawaiName}' tidak ditemukan."; continue; }
                    $userId = $user->id;
                }

                $platform    = PlatformPengaduan::firstOrCreate(['nama_platform' => $platformName]);
                $kategori    = KategoriTamu::firstOrCreate(['nama_kategori' => $kategoriName]);
                $statusPeng  = StatusPengaduan::firstOrCreate(['nama_status_pengaduan' => $statusPengName]);
                $statusTL    = StatusTindakLanjut::firstOrCreate(['nama_status_tindaklanjut' => $statusTLName]);

                // Handle multiple klasifikasi layanan (separated by comma)
                $klasifikasiIds = [];
                $klasifikasiNames = array_filter(array_map('trim', explode(',', $klasifikasiName)));
                foreach ($klasifikasiNames as $singleKlasifikasi) {
                    $klasifikasi = KlasifikasiLayanan::firstOrCreate(['nama_klasifikasi' => $singleKlasifikasi]);
                    $klasifikasiIds[] = $klasifikasi->id;
                }

                // Handle multiple PIC tim kerja (separated by comma)
                $timKerjaIds = [];
                $timKerjaNames = array_filter(array_map('trim', explode(',', $timKerjaName)));
                foreach ($timKerjaNames as $singleTimKerja) {
                    $timKerja = TimKerja::firstOrCreate(['nama_tim' => $singleTimKerja]);
                    $timKerjaIds[] = $timKerja->id;
                }

                $tglPengaduan = $this->parseDate($tglPengRaw);
                $tglTutup     = $this->parseDate($tglTutupRaw);
                $tglTL        = $this->parseDate($tglTLRaw);

                $buktiFlag = strtoupper(trim((string)($buktiFlagRaw ?? '')));
                if ($buktiFlag === '') $buktiFlag = 'TIDAK';
                if (!in_array($buktiFlag, ['ADA','TIDAK'])) { $this->errors[] = "Baris {$rowNumber}: Nilai 'Bukti Dokumen' tidak valid (ADA/TIDAK)."; continue; }

                // Jika flag ADA tapi list file kosong -> error
                if ($buktiFlag === 'ADA' && (empty($fileListRaw))) {
                    $this->errors[] = "Baris {$rowNumber}: Bukti Dokumen = ADA tetapi 'Daftar Nama File Bukti' kosong."; continue; }

                $pengaduan = Pengaduan::create([
                    'userid' => $userId,
                    'platformid' => $platform->id,
                    'kategoritamuid' => $kategori->id,
                    'statuspengaduanid' => $statusPeng->id,
                    'statustindaklanjutid' => $statusTL->id,
                    'tanggal_pengaduan' => $tglPengaduan,
                    'identitas_pelapor' => $identitasPelapor ?: null,
                    'nama_instansi' => $namaInstansi ?: null,
                    'nomor_agenda' => $nomorAgenda ?: null,
                    'tanggal_penyelesaian_pengaduan' => $tglTutup,
                    'tanggal_tindaklanjut' => $tglTL,
                    'bukti_dokumen_tindaklanjut' => $buktiFlag,
                    'deskripsi_tindaklanjut' => $deskripsiTL ?: null,
                    'deskripsi_pengaduan' => $deskripsiPeng,
                ]);

                // Attach multiple klasifikasi layanan
                if (!empty($klasifikasiIds)) {
                    $pengaduan->klasifikasi_layanan()->sync($klasifikasiIds);
                }

                // Attach multiple tim kerja
                if (!empty($timKerjaIds)) {
                    $pengaduan->tim_kerja()->sync($timKerjaIds);
                }

                $this->importedCount++;

                // File bukti
                if (!empty($fileListRaw)) {
                    $names = array_filter(array_map('trim', preg_split('/[;,]+/', (string)$fileListRaw)));
                    $foundCount = 0;
                    foreach ($names as $fnOriginal) {
                        if ($fnOriginal === '') continue;
                        $fn = $this->sanitizeListedFileName($fnOriginal);
                        if ($fn === '') continue;
                        $normalized = $this->normalizeFileName($fn);
                        $source = $this->fileIndex[$normalized] ?? null;

                        // Jika tidak ketemu, coba fallback hapus spasi ganda & karakter kutip
                        if (!$source) {
                            $alt = $this->normalizeFileName(str_replace(['"', "'"], '', preg_replace('/\s+/', ' ', $fn)));
                            if (isset($this->fileIndex[$alt])) { $source = $this->fileIndex[$alt]; $normalized = $alt; }
                        }

                        if (!$source) {
                            // Cari sugesti mirip (berbagi prefix)
                            $suggest = [];
                            foreach ($this->fileIndex as $k=>$p) { if (str_contains($k, substr($normalized,0, min(3, strlen($normalized))))) { $suggest[] = $k; if (count($suggest)>=3) break; } }
                            $msg = "Baris {$rowNumber}: File bukti '{$fnOriginal}' tidak ditemukan.";
                            if ($suggest) $msg .= ' Contoh nama tersedia: ' . implode(', ', $suggest);
                            $this->errors[] = $msg;
                            continue;
                        }

                        // Perbaikan: hanya anggap sudah di target jika benar berada di storage public resmi
                        $publicStoragePath1 = storage_path('app/public/dokumen-bukti-tindaklanjut');
                        $publicStoragePath2 = public_path('storage/dokumen-bukti-tindaklanjut');
                        $isAlreadyInTarget = str_starts_with($source, $publicStoragePath1) || str_starts_with($source, $publicStoragePath2);

                        $finalName = $isAlreadyInTarget ? basename($source) : (Str::random(6) . '_' . basename($source));
                        if (!$isAlreadyInTarget) {
                            $dirTarget = 'dokumen-bukti-tindaklanjut';
                            if (!Storage::disk('public')->exists($dirTarget)) {
                                Storage::disk('public')->makeDirectory($dirTarget);
                            }
                            $target = $dirTarget . '/' . $finalName;
                            try {
                                Storage::disk('public')->put($target, file_get_contents($source));
                            } catch (\Throwable $fe) {
                                $this->errors[] = "Baris {$rowNumber}: Gagal salin file '{$fnOriginal}' => " . $fe->getMessage();
                                continue;
                            }
                        }

                        $exists = \App\Models\BuktiTindakLanjut::where('pengaduanid',$pengaduan->id)->where('file_name',$finalName)->exists();
                        if (!$exists) {
                            BuktiTindakLanjut::create(['pengaduanid'=>$pengaduan->id,'file_name'=>$finalName]);
                        }
                        $foundCount++;
                    }
                    if ($buktiFlag === 'ADA' && $foundCount === 0) {
                        $pengaduan->update(['bukti_dokumen_tindaklanjut' => 'TIDAK']);
                        $this->errors[] = "Baris {$rowNumber}: Semua file bukti gagal / tidak ditemukan, flag diubah ke TIDAK.";
                    }
                }

                // File penyelesaian pengaduan
                if (!empty($filePenyelesaianRaw)) {
                    $names = array_filter(array_map('trim', preg_split('/[;,]+/', (string)$filePenyelesaianRaw)));
                    foreach ($names as $fnOriginal) {
                        if ($fnOriginal === '') continue;
                        $fn = $this->sanitizeListedFileName($fnOriginal);
                        if ($fn === '') continue;
                        $normalized = $this->normalizeFileName($fn);
                        
                        // Cari file dengan prefix folder penyelesaian
                        $source = $this->fileIndex['dokumen-penyelesaian-pengaduan/' . $normalized] 
                               ?? $this->fileIndex[$normalized] 
                               ?? null;

                        if (!$source) {
                            $this->errors[] = "Baris {$rowNumber}: File penyelesaian '{$fnOriginal}' tidak ditemukan.";
                            continue;
                        }

                        $publicStoragePath1 = storage_path('app/public/dokumen-penyelesaian-pengaduan');
                        $publicStoragePath2 = public_path('storage/dokumen-penyelesaian-pengaduan');
                        $isAlreadyInTarget = str_starts_with($source, $publicStoragePath1) || str_starts_with($source, $publicStoragePath2);

                        $finalName = $isAlreadyInTarget ? basename($source) : (Str::random(6) . '_' . basename($source));
                        if (!$isAlreadyInTarget) {
                            $dirTarget = 'dokumen-penyelesaian-pengaduan';
                            if (!Storage::disk('public')->exists($dirTarget)) {
                                Storage::disk('public')->makeDirectory($dirTarget);
                            }
                            $target = $dirTarget . '/' . $finalName;
                            try {
                                Storage::disk('public')->put($target, file_get_contents($source));
                            } catch (\Throwable $fe) {
                                $this->errors[] = "Baris {$rowNumber}: Gagal salin file penyelesaian '{$fnOriginal}' => " . $fe->getMessage();
                                continue;
                            }
                        }

                        // Gunakan model PengaduanFilePenyelesaian
                        $exists = \App\Models\PengaduanFilePenyelesaian::where('pengaduanid',$pengaduan->id)->where('nama_file',$finalName)->exists();
                        if (!$exists) {
                            \App\Models\PengaduanFilePenyelesaian::create([
                                'pengaduanid' => $pengaduan->id,
                                'nama_file' => $finalName,
                                'path_file' => $target ?? "dokumen-penyelesaian-pengaduan/{$finalName}",
                                'ukuran_file' => filesize($source),
                                'tipe_file' => pathinfo($source, PATHINFO_EXTENSION)
                            ]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->errors[] = "Baris {$rowNumber}: " . $e->getMessage();
            }
        }
        if ($this->errors) throw new \Exception("Terjadi kesalahan import:\n" . implode("\n", $this->errors));
    }

    protected function buildFileIndex(): void
    {
        if ($this->fileIndexBuilt) return;
        $dirs = array_merge($this->extraFileDirs, [
            storage_path('app/import_bukti'),
            storage_path('app/public/dokumen-bukti-tindaklanjut'),
            public_path('storage/dokumen-bukti-tindaklanjut'),
            storage_path('app/public/dokumen-penyelesaian-pengaduan'),
            public_path('storage/dokumen-penyelesaian-pengaduan'),
        ]);
        $seen = [];
        foreach ($dirs as $d) {
            if (!$d || !is_dir($d)) continue;
            $real = realpath($d);
            if (!$real || isset($seen[$real])) continue;
            $seen[$real] = true;
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($real, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if ($file->isDir()) continue;
                $name = basename($file->getFilename());
                $norm = $this->normalizeFileName($name);
                if ($norm === '') continue;
                // Simpan dengan prefix folder untuk membedakan tipe file
                $folderName = basename(dirname($file->getPathname()));
                $key = $folderName . '/' . $norm; // prefix dengan nama folder
                if (!isset($this->fileIndex[$key])) {
                    $this->fileIndex[$key] = $file->getPathname();
                }
                // Juga simpan tanpa prefix untuk backward compatibility
                if (!isset($this->fileIndex[$norm])) {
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
        if ($value === null || $value === '') return null;
        try {
            if (is_numeric($value)) {
                try { $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value); if ($dt) return $dt->format('Y-m-d'); } catch (\Throwable) {}
                try { return Carbon::createFromTimestamp((int)$value)->format('Y-m-d'); } catch (\Throwable) {}
            }
            $v = trim((string)$value); if ($v==='') return null;
            foreach (['Y-m-d','d/m/Y','d-m-Y','Y/m/d','m/d/Y','d M Y','d M y','Y-m-d H:i:s'] as $fmt) {
                try { return Carbon::createFromFormat($fmt, $v)->format('Y-m-d'); } catch (\Throwable) {}
            }
            return Carbon::parse($v)->format('Y-m-d');
        } catch (\Throwable) { return null; }
    }
}
