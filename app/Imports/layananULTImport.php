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
use Illuminate\Support\Collection;

/**
 * Import Layanan ULT
 *
 * Header columns from Export (must match):
 * - No, Pegawai, Jenis Layanan, Kategori Tamu, Klasifikasi Layanan
 * - Tim Kerja, Tanggal, Nama Tamu, Asal Tamu, Deskripsi Layanan
 * - Status Pengaduan, Tanggal Penyelesaian Pengaduan, Deskripsi Pengaduan
 * - Status Tindak Lanjut, Deskripsi Tindak Lanjut, File Penyelesaian Pengaduan
 * - Ajukan Berkas, Nama Berkas, Jumlah Berkas, Lampiran, Kelengkapan
 * - Kekurangan Berkas, Status Penerimaan Berkas, Tanggal Berkas Diterima
 */
class layananULTImport extends BaseImport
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
        $jenisLayananName = $this->colString($row, ['jenis_layanan', 'jenis-layanan', 'Jenis Layanan']);
        $kategoriName = $this->colString($row, ['kategori_tamu', 'kategori-tamu', 'Kategori Tamu']);
        $klasifikasiName = $this->colString($row, ['klasifikasi_layanan', 'klasifikasi-layanan', 'Klasifikasi Layanan']);
        $timKerjaName = $this->colString($row, ['pic_tim_kerja', 'PIC Tim Kerja', 'pic_tim_kerja', 'pic-tim-kerja']);

        // Guest/Service data
        $nama = $this->colString($row, ['nama_tamu', 'nama-tamu', 'Nama Tamu', 'nama', 'Nama']);
        $asal = $this->colString($row, ['asal_tamu', 'asal-tamu', 'Asal Tamu', 'asal', 'Asal', 'nama_instansi', 'nama-instansi']);
        $deskripsiLayanan = $this->colString($row, ['deskripsi_layanan', 'deskripsi-layanan', 'Deskripsi Layanan']);

        // Status and descriptions
        $statusPengName = $this->colString($row, ['status_layanan_informasi', 'status-layanan-informasi', 'Status Layanan Informasi']);
        $statusTLName = $this->colString($row, ['status_tindak_lanjut', 'status-tindak-lanjut', 'Status Tindak Lanjut']);
        $deskripsiPeng = $this->colString($row, ['deskripsi_layanan_informasi', 'deskripsi-layanan-informasi', 'Deskripsi Layanan Informasi']);
        $deskripsiTL = $this->colString($row, ['deskripsi_tindak_lanjut', 'deskripsi-tindak-lanjut', 'Deskripsi Tindak Lanjut']);

        // Dates
        $tanggalMasukRaw = $this->col($row, ['tanggal', 'Tanggal', 'tanggal_masuk', 'tanggal-masuk']);
        $tglPenyelesaianRaw = $this->col($row, ['tanggal_penyelesaian_layanan_informasi', 'tanggal-penyelesaian-layanan-informasi', 'Tanggal Penyelesaian Layanan Informasi']);

        // Files
        $fileListRaw = $this->colString($row, [
            'file_penyelesaian_layanan_informasi',
            'file-penyelesaian-layanan-informasi',
            'File Penyelesaian Layanan Informasi',
            'daftar_nama_file_bukti',
            'daftar-nama-file-bukti',
        ]);

        // Document submission data
        $ajukanBerkasRaw = $this->colString($row, ['ajukan_berkas', 'ajukan-berkas', 'Ajukan Berkas', 'dokumen']);
        $namaBerkas = $this->colString($row, ['nama_berkas', 'nama-berkas', 'Nama Berkas']);
        $jumlahBerkas = $this->colString($row, ['jumlah_berkas', 'jumlah-berkas', 'Jumlah Berkas']);
        $lampiran = $this->colString($row, ['lampiran', 'Lampiran']);
        $kelengkapan = $this->colString($row, ['kelengkapan', 'Kelengkapan']);
        $kekurangan = $this->colString($row, ['kekurangan_berkas', 'kekurangan-berkas', 'Kekurangan Berkas', 'kekurangan']);
        $statusPenerimaanBerkas = $this->colString($row, ['status_penerimaan_berkas', 'status-penerimaan-berkas', 'Status Penerimaan Berkas']);
        $tanggalDiterimaRaw = $this->col($row, ['tanggal_berkas_diterima', 'tanggal-berkas-diterima', 'Tanggal Berkas Diterima']);

        // Validate required fields
        $this->validateRequired([
            'jenis_layanan' => $jenisLayananName,
            'kategori_tamu' => $kategoriName,
            'klasifikasi_layanan' => $klasifikasiName,
            'pic_tim_kerja' => $timKerjaName,
            'nama_tamu' => $nama,
            'asal_tamu' => $asal,
            'tanggal' => $tanggalMasukRaw,
        ], [
            'jenis_layanan' => 'Jenis Layanan',
            'kategori_tamu' => 'Kategori Tamu',
            'klasifikasi_layanan' => 'Klasifikasi Layanan',
            'pic_tim_kerja' => 'PIC Tim Kerja',
            'nama_tamu' => 'Nama Tamu',
            'asal_tamu' => 'Asal Tamu',
            'tanggal' => 'Tanggal',
        ]);

        // userid yang disimpan SELALU pakai user yang sedang login.

        // Resolve master data WITHOUT creating new records
        $jenisLayanan = JenisLayanan::where('nama_layanan', $jenisLayananName)->first();
        if (! $jenisLayanan) {
            throw new \Exception("Jenis Layanan '{$jenisLayananName}' tidak ditemukan pada master data");
        }

        $kategori = KategoriTamu::where('nama_kategori', $kategoriName)->first();
        if (! $kategori) {
            throw new \Exception("Kategori Tamu '{$kategoriName}' tidak ditemukan pada master data");
        }

        // Handle multiple klasifikasi layanan (tanpa membuat data baru)
        $klasifikasiIds = [];
        $klasifikasiList = $this->parseList($klasifikasiName);
        foreach ($klasifikasiList as $kName) {
            $klasifikasi = KlasifikasiLayanan::where('nama_klasifikasi', $kName)->first();
            if (! $klasifikasi) {
                throw new \Exception("Klasifikasi Layanan '{$kName}' tidak ditemukan pada master data");
            }
            $klasifikasiIds[] = $klasifikasi->id;
        }

        // Handle multiple tim kerja (tanpa membuat data baru)
        $timKerjaIds = [];
        $timKerjaList = $this->parseList($timKerjaName);
        foreach ($timKerjaList as $tName) {
            $timKerja = TimKerja::where('nama_tim', $tName)->first();
            if (! $timKerja) {
                throw new \Exception("PIC Tim Kerja '{$tName}' tidak ditemukan pada master data");
            }
            $timKerjaIds[] = $timKerja->id;
        }

        // Optional status pengaduan and tindak lanjut (tanpa membuat data baru)
        $statusPengId = null;
        $statusTLId = null;
        if ($statusPengName !== '') {
            $statusPeng = StatusPengaduan::where('nama_status_pengaduan', $statusPengName)->first();
            if (! $statusPeng) {
                throw new \Exception("Status Layanan Informasi '{$statusPengName}' tidak ditemukan pada master data");
            }
            $statusPengId = $statusPeng->id;
        }
        if ($statusTLName !== '') {
            $statusTL = StatusTindakLanjut::where('nama_status_tindaklanjut', $statusTLName)->first();
            if (! $statusTL) {
                throw new \Exception("Status Tindak Lanjut '{$statusTLName}' tidak ditemukan pada master data");
            }
            $statusTLId = $statusTL->id;
        }

        // Parse dates
        $tanggalMasuk = $this->parseDate($tanggalMasukRaw) ?: now()->format('Y-m-d H:i:s');
        $tglPenyelesaian = $this->parseDate($tglPenyelesaianRaw);
        $tanggalDiterima = $this->parseDate($tanggalDiterimaRaw);

        // Validate and normalize ajukan berkas
        $ajukanBerkas = strtoupper(trim($ajukanBerkasRaw));
        if ($ajukanBerkas === '') {
            $ajukanBerkas = 'TIDAK';
        }
        if (! in_array($ajukanBerkas, ['YA', 'TIDAK'])) {
            throw new \Exception("Nilai 'Ajukan Berkas' tidak valid (YA/TIDAK), ditemukan: '{$ajukanBerkasRaw}'");
        }

        // Create layanan ULT record
        $layananULT = LayananULT::create([
            'userid' => auth()->id(),
            'jenislayananid' => $jenisLayanan->id,
            'kategoritamuid' => $kategori->id,
            'nama' => $nama,
            'asal' => $asal,
            'tanggal' => $tanggalMasuk,
            'deskripsi_layanan' => $deskripsiLayanan ?: null,
            'statustindaklanjutid' => $statusTLId,
            'deskripsi_tindaklanjut' => $deskripsiTL ?: null,
            'statuspengaduanid' => $statusPengId,
            'deskripsi_pengaduan' => $deskripsiPeng ?: null,
            'tanggal_penyelesaian_pengaduan' => $tglPenyelesaian,
            'dokumen' => $ajukanBerkas ?: 'TIDAK',
            'status_penerimaan_berkas' => $statusPenerimaanBerkas ?: 'Belum Diterima',
            'tanggal_diterima' => $tanggalDiterima ?: null,
        ]);

        // Attach many-to-many relationships
        if (! empty($klasifikasiIds)) {
            $layananULT->klasifikasi_layanan()->attach($klasifikasiIds);
        }
        if (! empty($timKerjaIds)) {
            $layananULT->tim_kerja()->attach($timKerjaIds);
        }

        // Create tanda terima if ajukan berkas = YA
        if ($ajukanBerkas === 'YA' && ($namaBerkas || $jumlahBerkas)) {
            TandaTerima::create([
                'layananultid' => $layananULT->id,
                'nama_berkas' => $namaBerkas ?: null,
                'jumlah_berkas' => $jumlahBerkas ?: null,
                'lampiran' => $lampiran ?: null,
                'kelengkapan' => $kelengkapan ?: null,
                'kekurangan' => $kekurangan ?: null,
            ]);
        }

        // Handle file penyelesaian
        if ($fileListRaw !== '') {
            $fileList = $this->parseFileList($fileListRaw);

            if (! empty($fileList)) {
                $processed = $this->processFileList(
                    $fileList,
                    'dokumen-penyelesaian-layanan-informasi',
                    'dokumen_penyelesaian_layanan_informasi'
                );

                // Report not found files as warnings
                foreach ($processed['notFound'] as $notFoundFile) {
                    $this->addError("File Penyelesaian '{$notFoundFile}' tidak ditemukan");
                }

                // Create file records for found files
                foreach ($processed['found'] as $fileInfo) {
                    $filename = basename($fileInfo['path']);
                    $exists = LayananUltFilePenyelesaian::where('layananultid', $layananULT->id)
                        ->where('nama_file', $filename)
                        ->exists();

                    if (! $exists) {
                        LayananUltFilePenyelesaian::create([
                            'layananultid' => $layananULT->id,
                            'nama_file' => $filename,
                            'path_file' => $fileInfo['path'],
                            'ukuran_file' => $fileInfo['size'],
                            'tipe_file' => $fileInfo['type'],
                        ]);
                    }
                }
            }
        }
    }
}
