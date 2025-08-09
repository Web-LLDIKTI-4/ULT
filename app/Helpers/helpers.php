<?php

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (! function_exists('log_aktivitas')) {
    function log_aktivitas(string $aktivitas): void
    {
        $user = Auth::user(); // akan selalu ada karena kita tidak izinkan anonymous

        // Tambahkan pengecekan tambahan jika perlu
        if (!$user) {
            return; // Tidak mencatat log jika tidak login
        }

        LogAktivitas::create([
            'user_id' => $user->id,
            'aktivitas' => $aktivitas,
        ]);
    }
}

if (! function_exists('safe_image_url')) {
    function safe_image_url($filename, $folder = 'logo', $fallback = 'images/logo.png', $addTimestamp = false)
    {
        if (!$filename) {
            return asset($fallback);
        }
        
        $fullPath = public_path("storage/{$folder}/{$filename}");
        
        if (file_exists($fullPath)) {
            $url = asset("storage/{$folder}/{$filename}");
            
            // Selalu tambahkan timestamp untuk avatar agar tidak ter-cache
            if ($addTimestamp || $folder === 'foto_user') {
                $url .= '?t=' . filemtime($fullPath);
            }
            
            return $url;
        }
        
        return asset($fallback);
    }
}
