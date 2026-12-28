<?php

namespace App\Models\Concerns;

use App\Models\LayananUltFilePenyelesaian;
use App\Models\PengaduanFilePenyelesaian;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/** File penyelesaian ULT dan Layanan Informasi, disimpan di disk public. */
trait BerkasPenyelesaian
{
    public const FOLDER = 'dokumen-penyelesaian-pengaduan';

    /** Format yang diterima, sama dengan aturan mimes di form */
    public const FORMAT = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xlsx', 'mp3', 'mp4', 'zip'];

    protected static function bootBerkasPenyelesaian(): void
    {
        static::deleted(function (self $berkas) {
            // Data lama bisa berbagi satu file, jadi hapus hanya jika tidak dipakai lagi
            $masihDipakai = LayananUltFilePenyelesaian::where('path_file', $berkas->path_file)->exists()
                || PengaduanFilePenyelesaian::where('path_file', $berkas->path_file)->exists();

            if (! $masihDipakai) {
                Storage::disk('public')->delete($berkas->path_file);
            }
        });
    }

    /** Simpan file dengan nama acak agar tidak saling menimpa, lalu kembalikan kolom untuk database */
    public static function simpanFile(File|UploadedFile $file, string $nama): array
    {
        return [
            'nama_file' => $nama,
            'path_file' => Storage::disk('public')->putFile(self::FOLDER, $file) ?: throw new RuntimeException("Gagal menyimpan file '{$nama}'."),
            'ukuran_file' => $file->getSize(),
            'tipe_file' => $file->getMimeType() ?: 'application/octet-stream',
        ];
    }
}
