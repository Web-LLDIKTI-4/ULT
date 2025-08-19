<?php

if (!function_exists('safe_image_url')) {
    function safe_image_url($filename = null, $folder = 'images', $default = null)
    {
        // Default image jika tidak diberikan
        $defaultImage = $default ?? ($folder . '/avatar.png');

        // Jika filename kosong atau null, gunakan default
        if (empty($filename)) {
            return asset($defaultImage);
        }

        // Path lengkap file
        $fullPath = $folder . '/' . $filename;
        $publicPath = public_path($fullPath);

        // Cek apakah file ada di public directory
        if (file_exists($publicPath)) {
            return asset($fullPath);
        }

        // Jika file tidak ditemukan, gunakan default
        return asset($defaultImage);
    }
}

if (!function_exists('format_text')) {
    function format_text($text)
    {
        // Escape supaya aman dari XSS
        $text = e($text);

        // Deteksi URL http / https
        $text = preg_replace(
            '#\bhttps?://[^\s<]+#i',
            '<a href="$0" target="_blank" class="text-blue-600 underline">$0</a>',
            $text
        );

        // Ubah new line ke <br>
        return nl2br($text);
    }
}

