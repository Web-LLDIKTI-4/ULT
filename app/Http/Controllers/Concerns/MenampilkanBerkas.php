<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;

trait MenampilkanBerkas
{
    /** Kirim file lewat aplikasi. Fitur lama memakai disk public, fitur baru disk local (privat). PDF dan media dibuka di browser, jenis lain diunduh. */
    protected function tampilkanBerkas(string $path, string $nama, string $namaDisk = 'public'): BinaryFileResponse
    {
        $disk = Storage::disk($namaDisk);
        abort_unless($disk->exists($path), 404, 'File tidak ditemukan.');

        $amanDibuka = preg_match('#^(application/pdf|image/(jpeg|png|gif|webp)|(video|audio)/[\w.-]+)$#', (string) $disk->mimeType($path));
        $nama = str_replace(['/', '\\'], '_', $nama);

        // response()->file mendukung Range (pemutar video), tapi bawaannya boleh di-cache publik
        return response()->file($disk->path($path), [
            'Content-Disposition' => HeaderUtils::makeDisposition(
                $amanDibuka ? 'inline' : 'attachment',
                $nama,
                preg_replace('/[^\w.\- ]/', '_', Str::ascii($nama))
            ),
            'X-Content-Type-Options' => 'nosniff',
        ])->setPrivate();
    }
}
