<?php

if (! function_exists('safe_image_url')) {
    function safe_image_url($filename = null, $folder = 'images', $default = null)
    {
        // Default image jika tidak diberikan
        $defaultImage = $default ?? ($folder.'/avatar.png');

        // Jika filename kosong atau null, gunakan default
        if (empty($filename)) {
            return asset($defaultImage);
        }

        // Cek apakah menggunakan storage (untuk foto_profiles)
        if ($folder === 'foto_profiles') {
            // Untuk foto profile, gunakan Storage dengan nama file saja
            $storageFile = "foto_profiles/{$filename}";

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageFile)) {
                return \Illuminate\Support\Facades\Storage::url($storageFile);
            }
        } else {
            // Untuk file lain, gunakan public path (legacy)
            $fullPath = $folder.'/'.$filename;
            $publicPath = public_path($fullPath);

            if (file_exists($publicPath)) {
                return asset($fullPath);
            }
        }

        // Jika file tidak ditemukan, gunakan default
        return asset($defaultImage);
    }
}

if (! function_exists('format_text')) {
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

if (! function_exists('darken_color')) {
    /**
     * Gelapkan warna HEX berdasarkan persentase (0-100).
     * Contoh: darken_color('#14438B', 15)
     */
    function darken_color($hexColor, int $percent = 10): string
    {
        if (! $hexColor) {
            return '#000000';
        }
        $hex = ltrim(trim($hexColor), '#');
        // expand 3-digit hex
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6 || preg_match('/[^0-9a-fA-F]/', $hex)) {
            // jika bukan hex valid, kembalikan asalnya (dengan # jika perlu)
            return str_starts_with($hexColor, '#') ? $hexColor : ('#'.$hexColor);
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $p = max(0, min(100, $percent));
        $ratio = (100 - $p) / 100; // 15% -> 0.85

        $r = (int) round($r * $ratio);
        $g = (int) round($g * $ratio);
        $b = (int) round($b * $ratio);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}

if (! function_exists('signature')) {
    function signature($nama)
    {
        $parts = preg_split('/\s+/', trim($nama));

        if (count($parts) === 0) {
            return '';
        }

        $result = $parts[0];

        for ($i = 1; $i < count($parts); $i++) {
            // Skip bagian yang mengandung titik (seperti S.E., M.Kom., dll)
            if (strpos($parts[$i], '.') !== false) {
                continue;
            }
            $result .= ' '.strtoupper(mb_substr($parts[$i], 0, 1));
        }

        return $result;
    }
}

if (! function_exists('get_real_ip')) {
    /**
     * Get real IP address from request, checking various headers
     * This is useful when behind proxies, load balancers, or CDN
     */
    function get_real_ip()
    {
        $request = request();
        
        // Try to get IP from various headers in order of priority
        $headers = [
            'HTTP_CF_CONNECTING_IP',    // Cloudflare
            'HTTP_X_REAL_IP',            // Nginx proxy
            'HTTP_X_FORWARDED_FOR',      // Standard proxy header
            'HTTP_CLIENT_IP',            // Proxy
            'REMOTE_ADDR'                // Direct connection
        ];
        
        foreach ($headers as $header) {
            if ($ip = $request->server($header)) {
                // X-Forwarded-For can contain multiple IPs, get the first one
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }
                
                // Validate IP
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        
        // Fallback to Laravel's ip() method
        return $request->ip();
    }
}

if (! function_exists('get_location_from_ip')) {
    /**
     * Get location information from IP address using ip-api.com (free, no API key needed)
     * Returns string like: "Jakarta, Indonesia" or "-" if failed
     */
    function get_location_from_ip($ip)
    {
        // Skip for localhost/private IPs
        if (in_array($ip, ['127.0.0.1', '::1', 'localhost']) || empty($ip)) {
            return 'Localhost';
        }

        // Check if it's a private IP range
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return 'Private Network';
        }

        try {
            // Use ip-api.com free service (limit: 45 requests per minute)
            // Added fields: city, regionName, country, timezone, isp
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get("http://ip-api.com/json/{$ip}?fields=status,message,country,regionName,city,timezone,isp");
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['status']) && $data['status'] === 'success') {
                    $city = $data['city'] ?? '';
                    $region = $data['regionName'] ?? '';
                    $country = $data['country'] ?? '';
                    
                    // Format: City, Region, Country or City, Country
                    $location = [];
                    if ($city) $location[] = $city;
                    if ($region && $region !== $city) $location[] = $region;
                    if ($country) $location[] = $country;
                    
                    return !empty($location) ? implode(', ', $location) : '-';
                }
                
                // Log error jika ada
                if (isset($data['message'])) {
                    \Illuminate\Support\Facades\Log::warning('IP Location API Error', [
                        'ip' => $ip,
                        'message' => $data['message']
                    ]);
                }
            } else {
                \Illuminate\Support\Facades\Log::warning('IP Location API Failed', [
                    'ip' => $ip,
                    'status' => $response->status()
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('IP Location Exception', [
                'ip' => $ip,
                'error' => $e->getMessage()
            ]);
        }
        
        return '-';
    }
}
