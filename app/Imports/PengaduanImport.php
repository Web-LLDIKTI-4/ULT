<?php

namespace App\Imports;

use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\Pengaduan;
use App\Models\PengaduanFilePenyelesaian;
use App\Models\PlatformPengaduan;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Import Pengaduan
 *
 * Header columns from Export (must match):
 * - No, Nama Pegawai, Platform, Identitas Pelapor, Nomor Agenda
 * - Asal, Kategori Tamu, Klasifikasi Layanan, Tanggal Pengaduan
 * - PIC Tim Kerja, Status Pengaduan, Deskripsi Pengaduan
 * - Tanggal Penyelesaian Pengaduan, Status Tindak Lanjut
 * - Tanggal Tindak Lanjut, Deskripsi Tindak Lanjut
 * - Daftar Nama File Penyelesaian Pengaduan
 */
class PengaduanImport extends BaseImport
{
    /**
     * Define directories to search for files
     */
    protected function getFileDirectories(): array
    {
        return [
            storage_path('app/import_bukti'),
            storage_path('app/public/dokumen-penyelesaian-pengaduan'),
            public_path('storage/dokumen-penyelesaian-pengaduan'),
        ];
    }

    /**
     * Process individual row
     */
    protected function processRow(Collection $row): void
    {
        // Extract basic data with flexible column name matching
        // $pegawaiName = $this->colString($row, ['nama_pegawai', 'nama-pegawai', 'Nama Pegawai', 'pegawai']);
        $platformName = $this->colString($row, ['platform', 'Platform']);
        $kategoriName = $this->colString($row, ['kategori_tamu', 'kategori-tamu', 'Kategori Tamu']);
        $klasifikasiName = $this->colString($row, ['klasifikasi_layanan', 'klasifikasi-layanan', 'Klasifikasi Layanan']);
        $statusPengName = $this->colString($row, ['status_layanan_informasi', 'status-layanan-informasi', 'Status Layanan Informasi']);
        $statusTLName = $this->colString($row, ['status_tindak_lanjut', 'status-tindak-lanjut', 'Status Tindak Lanjut']);
        $kategoriLayananInformasi = $this->colString($row, ['kategori_layanan_informasi', 'kategori-layanan-informasi', 'Kategori Layanan Informasi']);
        $timKerjaName = $this->colString($row, ['pic_tim_kerja', 'pic-tim-kerja', 'PIC Tim Kerja', 'pic_tim_kerja']);

        $identitasPelapor = $this->colString($row, ['identitas_pelapor', 'identitas-pelapor', 'Identitas Pelapor']);
        $namaInstansi = $this->colString($row, ['asal', 'Asal', 'nama_instansi', 'nama-instansi', 'Nama Instansi']);
        $nomorAgenda = $this->colString($row, ['nomor_agenda', 'nomor-agenda', 'Nomor Agenda']);
        $deskripsiPeng = $this->colString($row, ['deskripsi_layanan_informasi', 'deskripsi-layanan-informasi', 'Deskripsi Layanan Informasi']);
        $deskripsiTL = $this->colString($row, ['deskripsi_tindak_lanjut', 'deskripsi-tindak-lanjut', 'Deskripsi Tindak Lanjut']);

        // Parse dates
        $tglPengaduan = $this->parseDate($this->col($row, ['tanggal_layanan_informasi', 'tanggal-layanan-informasi', 'Tanggal Layanan Informasi']));
        $tglPenyelesaian = $this->parseDate($this->col($row, ['tanggal_penyelesaian_layanan_informasi', 'tanggal-penyelesaian-layanan-informasi', 'Tanggal Penyelesaian Layanan Informasi']));
        $tglTL = $this->parseDate($this->col($row, ['tanggal_tindak_lanjut', 'tanggal-tindak-lanjut', 'Tanggal Tindak Lanjut']));

        // File list
        $filePenyelesaianRaw = $this->colString($row, [
            'file_penyelesaian_layanan_informasi',
            'file-penyelesaian-layanan-informasi',
            'File Penyelesaian Layanan Informasi',
            'file_penyelesaian',
        ]);

        // Validate required fields
        $this->validateRequired([
            'platform' => $platformName,
            'kategori_tamu' => $kategoriName,
            'klasifikasi_layanan' => $klasifikasiName,
            'status_pengaduan' => $statusPengName,
            'status_tindak_lanjut' => $statusTLName,
            'kategori_layanan_informasi' => $kategoriLayananInformasi,
            'pic_tim_kerja' => $timKerjaName,
            'deskripsi_pengaduan' => $deskripsiPeng,
        ], [
            'platform' => 'Platform',
            'kategori_tamu' => 'Kategori Tamu',
            'klasifikasi_layanan' => 'Klasifikasi Layanan',
            'status_pengaduan' => 'Status Layanan Informasi',
            'status_tindak_lanjut' => 'Status Tindak Lanjut',
            'kategori_layanan_informasi' => 'Kategori Layanan Informasi',
            'pic_tim_kerja' => 'PIC Tim Kerja',
            'deskripsi_pengaduan' => 'Deskripsi Layanan Informasi',
        ]);

        // Resolve or create related records
        // $userId = $this->currentUserId;
        // if ($pegawaiName !== '') {
        //     $user = User::where('name', $pegawaiName)->first();
        //     if (! $user) {
        //         throw new \Exception("Nama Pegawai '{$pegawaiName}' tidak ditemukan");
        //     }
        //     $userId = $user->id;
        // }

        // Resolve master data WITHOUT creating new records
        $platform = PlatformPengaduan::where('nama_platform', $platformName)->first();
        if (! $platform) {
            throw new \Exception("Platform '{$platformName}' tidak ditemukan pada master data");
        }

        $kategori = KategoriTamu::where('nama_kategori', $kategoriName)->first();
        if (! $kategori) {
            throw new \Exception("Kategori Tamu '{$kategoriName}' tidak ditemukan pada master data");
        }

        $statusPeng = StatusPengaduan::where('nama_status_pengaduan', $statusPengName)->first();
        if (! $statusPeng) {
            throw new \Exception("Status Layanan Informasi '{$statusPengName}' tidak ditemukan pada master data");
        }

        $statusTL = StatusTindakLanjut::where('nama_status_tindaklanjut', $statusTLName)->first();
        if (! $statusTL) {
            throw new \Exception("Status Tindak Lanjut '{$statusTLName}' tidak ditemukan pada master data");
        }

        // Handle multiple klasifikasi layanan (tanpa membuat data baru)
        $klasifikasiIds = [];
        $klasifikasiList = $this->parseList($klasifikasiName);
        foreach ($klasifikasiList as $singleKlasifikasi) {
            $klasifikasi = KlasifikasiLayanan::where('nama_klasifikasi', $singleKlasifikasi)->first();
            if (! $klasifikasi) {
                throw new \Exception("Klasifikasi Layanan '{$singleKlasifikasi}' tidak ditemukan pada master data");
            }
            $klasifikasiIds[] = $klasifikasi->id;
        }

        // Handle multiple PIC tim kerja (tanpa membuat data baru)
        $timKerjaIds = [];
        $timKerjaList = $this->parseList($timKerjaName);
        foreach ($timKerjaList as $singleTimKerja) {
            $timKerja = TimKerja::where('nama_tim', $singleTimKerja)->first();
            if (! $timKerja) {
                throw new \Exception("PIC Tim Kerja '{$singleTimKerja}' tidak ditemukan pada master data");
            }
            $timKerjaIds[] = $timKerja->id;
        }

        // Create pengaduan record
        $pengaduan = Pengaduan::create([
            'userid' => auth()->id(),
            'platformid' => $platform->id,
            'kategoritamuid' => $kategori->id,
            'statuspengaduanid' => $statusPeng->id,
            'statustindaklanjutid' => $statusTL->id,
            'tanggal_pengaduan' => $tglPengaduan,
            'identitas_pelapor' => $identitasPelapor ?: null,
            'nama_instansi' => $namaInstansi ?: null,
            'nomor_agenda' => $nomorAgenda ?: null,
            'tanggal_penyelesaian_pengaduan' => $tglPenyelesaian,
            'tanggal_tindaklanjut' => $tglTL,
            'bukti_dokumen_tindaklanjut' => 'TIDAK', // Feature removed
            'deskripsi_tindaklanjut' => $deskripsiTL ?: null,
            'deskripsi_pengaduan' => $deskripsiPeng,
            'kategori_layanan_informasi' => $kategoriLayananInformasi ?: null,
        ]);

        // Attach many-to-many relationships
        if (! empty($klasifikasiIds)) {
            $pengaduan->klasifikasi_layanan()->sync($klasifikasiIds);
        }
        if (! empty($timKerjaIds)) {
            $pengaduan->tim_kerja()->sync($timKerjaIds);
        }

        // Handle file penyelesaian
        if ($filePenyelesaianRaw !== '') {
            $fileList = $this->parseFileList($filePenyelesaianRaw);

            if (! empty($fileList)) {
                $processed = $this->processFileList(
                    $fileList,
                    'dokumen-penyelesaian-layanan-informasi',
                    'dokumen_penyelesaian_layanan_informasi'
                );

                // Report not found files as warnings (don't stop import)
                foreach ($processed['notFound'] as $notFoundFile) {
                    $this->addError("File penyelesaian '{$notFoundFile}' tidak ditemukan");
                }

                // Create file records
                foreach ($processed['found'] as $fileInfo) {
                    $exists = PengaduanFilePenyelesaian::where('pengaduanid', $pengaduan->id)
                        ->where('nama_file', basename($fileInfo['path']))
                        ->exists();

                    if (! $exists) {
                        PengaduanFilePenyelesaian::create([
                            'pengaduanid' => $pengaduan->id,
                            'nama_file' => basename($fileInfo['path']),
                            'path_file' => $fileInfo['path'],
                            'ukuran_file' => $fileInfo['size'],
                            'tipe_file' => pathinfo($fileInfo['path'], PATHINFO_EXTENSION),
                        ]);
                    }
                }
            }
        }
    }
}
