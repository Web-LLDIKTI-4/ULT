<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Settings;
use App\Services\ProductionApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PrintAntrianController extends Controller
{
    protected $productionApi;

    protected $setting;

    protected $printerID;

    protected $printerPort;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient;

        // Cache settings to avoid repeated DB queries
        $this->setting = Cache::remember('app_settings', 3600, function () {
            return Settings::first();
        });

        // $this->printerIp = env('PRINTER_IP', '192.168.123.100');
        $this->printerID = env('PRINTER_ID', 'XP-80C');
        $this->printerPort = env('PRINTER_PORT', 9100);
    }

    public function index()
    {
        // $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index');
    }

    public function printStruk(Request $request)
    {
        try {
            // Generate queue number dengan query yang lebih efisien
            $today = now()->format('Y-m-d');
            $useProduction = env('SYNC_TO_PRODUCTION', false);
            $lastNumber = 0;
            $queueNumber = '';

            if ($useProduction) {
                // === MODE PRODUCTION: Write ke database production via API ===
                if (!$this->productionApi->isEnabled()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production API tidak aktif. Silakan cek konfigurasi SYNC_TO_PRODUCTION, PRODUCTION_API_URL, dan API_TOKEN di file .env',
                    ], 500);
                }

                // Ambil nomor antrian terakhir dari PRODUCTION
                try {
                    $lastQueueNumberProduction = $this->productionApi->getLastQueueNumber('ULT');
                    if ($lastQueueNumberProduction) {
                        $lastNumber = (int) substr($lastQueueNumberProduction, 3);
                    }
                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Gagal terhubung ke database production: ' . $e->getMessage(),
                    ], 500);
                }

                // Generate nomor baru
                $nextNumber = $lastNumber + 1;
                $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // ANTI-DUPLIKAT: Cek nomor yang sudah ada di production
                $maxAttempts = 100;
                $attempts = 0;

                while ($attempts < $maxAttempts) {
                    $existingInProduction = $this->productionApi->checkQueueExists($queueNumber, $today);
                    
                    if ($existingInProduction) {
                        $nextNumber++;
                        $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                        $attempts++;
                    } else {
                        break;
                    }
                }

                if ($attempts >= $maxAttempts) {
                    throw new \Exception('Tidak dapat menemukan nomor antrian yang tersedia');
                }

                // WRITE KE PRODUCTION
                $queueData = [
                    'number' => $queueNumber,
                    'counterid' => null,
                    'status' => 'waiting',
                    'called_at' => null,
                    'finished_at' => null,
                ];

                $syncSuccess = $this->productionApi->syncQueue($queueData);

                if (!$syncSuccess) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Gagal menyimpan antrian ke database production',
                    ], 500);
                }
            } else {
                // === MODE LOKAL: Write ke database lokal ===
                // Ambil nomor antrian terakhir dari database lokal
                $lastQueue = Queue::whereDate('created_at', $today)
                    ->where('number', 'like', 'ULT%')
                    ->orderByRaw('CAST(SUBSTRING(number, 4) AS UNSIGNED) DESC')
                    ->first();

                if ($lastQueue) {
                    $lastNumber = (int) substr($lastQueue->number, 3);
                }

                // Generate nomor baru
                $nextNumber = $lastNumber + 1;
                $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // ANTI-DUPLIKAT: Cek nomor yang sudah ada di lokal
                $maxAttempts = 100;
                $attempts = 0;

                while ($attempts < $maxAttempts) {
                    $existingLocal = Queue::where('number', $queueNumber)
                        ->whereDate('created_at', $today)
                        ->exists();
                    
                    if ($existingLocal) {
                        $nextNumber++;
                        $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                        $attempts++;
                    } else {
                        break;
                    }
                }

                if ($attempts >= $maxAttempts) {
                    throw new \Exception('Tidak dapat menemukan nomor antrian yang tersedia');
                }

                // WRITE KE DATABASE LOKAL
                $queue = Queue::create([
                    'number' => $queueNumber,
                    'counter_id' => null,
                    'status' => 'waiting',
                    'called_at' => null,
                    'finished_at' => null,
                ]);

                if (!$queue) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Gagal menyimpan antrian ke database lokal',
                    ], 500);
                }
            }

            // Print struk
            try {
                // Set timeout yang lebih pendek untuk avoid hanging
                $connector = new WindowsPrintConnector($this->printerID, $this->printerPort, 5); // 5 second timeout
                $printer = new Printer($connector);

                // Print logo (dengan cache)
                $this->printLogo($printer);

                // Print header
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->setEmphasis(true);
                $printer->text(($this->setting->app_name_singkatan ?? 'NAMA APLIKASI')."\n");
                $printer->setEmphasis(false);
                $printer->text(($this->setting->instansi_singkatan ?? 'INSTANSI')."\n");
                $printer->text("-----------------------------\n");

                // Print nomor antrian (lebih efisien)
                $printer->setTextSize(1, 1);
                $printer->setEmphasis(true);
                $printer->text("NOMOR ANTRIAN\n");
                $printer->setTextSize(2, 2);
                $printer->text($queueNumber."\n");
                $printer->setTextSize(1, 1);
                $printer->setEmphasis(false);
                $printer->text(now()->format('d-m-Y H:i')."\n");
                $printer->text("-----------------------------\n");

                // Footer
                $printer->text("Terima kasih\n");
                $printer->feed(3);
                $printer->cut();
                $printer->close();

                $dbMode = $useProduction ? 'production' : 'lokal';
                return response()->json([
                    'status' => 'success',
                    'message' => "Struk berhasil dicetak dan data tersimpan di database {$dbMode}",
                    'queue_number' => $queueNumber,
                    'mode' => $dbMode,
                ]);

            } catch (\Exception $e) {
                // Print error - antrian sudah tersimpan tapi gagal print
                // Return error tapi dengan status yang lebih informatif
                $dbMode = $useProduction ? 'production' : 'lokal';
                return response()->json([
                    'status' => 'warning',
                    'message' => "Data tersimpan di database {$dbMode}, tapi gagal mencetak: ".$e->getMessage(),
                    'queue_number' => $queueNumber,
                    'detail' => "Antrian sudah dibuat di database {$dbMode}, tapi printer gagal terkoneksi",
                    'mode' => $dbMode,
                ], 200); // Tetap 200 karena queue sudah tersimpan
            }
        } catch (\Exception $e) {
            // General error
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membuat antrian: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Print logo dengan caching untuk performa
     */
    private function printLogo(Printer $printer): void
    {
        // Skip logo jika disabled
        if (! env('PRINT_LOGO', true)) {
            return;
        }

        $logoPath = $this->setting->logo
            ? public_path('images/'.$this->setting->logo)
            : public_path('images/default/logo.png');

        if (! file_exists($logoPath)) {
            return;
        }

        try {
            // Cache optimized logo untuk reuse dengan threshold parameter
            $threshold = env('THERMAL_LOGO_THRESHOLD', 180);
            $cacheKey = 'thermal_logo_mono_'.md5($logoPath.filemtime($logoPath).$threshold);

            $optimizedPath = Cache::remember($cacheKey, 86400, function () use ($logoPath) {
                return $this->optimizeImageForThermalPrint($logoPath, 300);
            });

            if ($optimizedPath && file_exists($optimizedPath)) {
                $logo = EscposImage::load($optimizedPath, false);
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->bitImage($logo);
                $printer->feed();
            }
        } catch (\Exception $e) {
            // Silent fail - continue without logo
        }
    }

    /**
     * Optimize image untuk thermal printer dengan caching
     */
    private function optimizeImageForThermalPrint(string $imagePath, int $maxWidth = 300): ?string
    {
        try {
            $imageInfo = @getimagesize($imagePath);
            if (! $imageInfo) {
                return null;
            }

            $mime = $imageInfo['mime'];

            // Load source image
            $src = match ($mime) {
                'image/jpeg' => @imagecreatefromjpeg($imagePath),
                'image/png' => @imagecreatefrompng($imagePath),
                'image/gif' => @imagecreatefromgif($imagePath),
                default => null
            };

            if (! $src) {
                return null;
            }

            $origW = imagesx($src);
            $origH = imagesy($src);

            // Calculate new dimensions
            $newW = min($origW, $maxWidth);
            $newH = (int) (($origH * $newW) / $origW);

            // Create resized image
            $resized = imagecreatetruecolor($newW, $newH);

            // Set white background
            $white = imagecolorallocate($resized, 255, 255, 255);
            $black = imagecolorallocate($resized, 0, 0, 0);
            imagefilledrectangle($resized, 0, 0, $newW, $newH, $white);

            // Resize image
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

            // Convert to monochrome (black and white only) dengan Floyd-Steinberg dithering
            $monochrome = imagecreatetruecolor($newW, $newH);
            $monoWhite = imagecolorallocate($monochrome, 255, 255, 255);
            $monoBlack = imagecolorallocate($monochrome, 0, 0, 0);
            imagefilledrectangle($monochrome, 0, 0, $newW, $newH, $monoWhite);

            // Get threshold value
            $threshold = env('THERMAL_LOGO_THRESHOLD', 180);

            // Simple threshold method (untuk performa lebih baik)
            for ($x = 0; $x < $newW; $x++) {
                for ($y = 0; $y < $newH; $y++) {
                    $rgb = imagecolorat($resized, $x, $y);
                    $r = ($rgb >> 16) & 0xFF;
                    $g = ($rgb >> 8) & 0xFF;
                    $b = $rgb & 0xFF;

                    // Calculate brightness menggunakan luminance formula
                    $brightness = ($r * 0.299 + $g * 0.587 + $b * 0.114);

                    // Convert to pure black or white
                    if ($brightness < $threshold) {
                        imagesetpixel($monochrome, $x, $y, $monoBlack);
                    } else {
                        imagesetpixel($monochrome, $x, $y, $monoWhite);
                    }
                }
            }

            // Save to persistent cache file (bukan temp)
            $cacheDir = storage_path('app/logo_cache');
            if (! is_dir($cacheDir)) {
                mkdir($cacheDir, 0755, true);
            }

            $cachedFile = $cacheDir.'/logo_mono_'.md5($imagePath.filemtime($imagePath)).'.png';
            imagepng($monochrome, $cachedFile);

            // Cleanup
            imagedestroy($src);
            imagedestroy($resized);
            imagedestroy($monochrome);

            return $cachedFile;

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Clear cache (dipanggil saat settings diupdate)
     */
    public function clearCache(): void
    {
        Cache::forget('app_settings');

        // Clear logo cache dengan pattern baru
        $cacheKeys = ['thermal_logo_', 'thermal_logo_mono_'];
        foreach ($cacheKeys as $pattern) {
            // Hapus cache dengan pattern tertentu (memerlukan implementasi lebih lanjut jika perlu)
            Cache::flush(); // Untuk sementara flush semua cache
        }

        // Hapus cached logo files
        $cacheDir = storage_path('app/logo_cache');
        if (is_dir($cacheDir)) {
            $files = glob("$cacheDir/*");
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }
    }
}
