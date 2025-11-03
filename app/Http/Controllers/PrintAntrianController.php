<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Settings;
use App\Services\ProductionApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PrintAntrianController extends Controller
{
    protected $productionApi;

    protected $setting;

    protected $printerIp;

    protected $printerPort;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient;

        // Cache settings to avoid repeated DB queries
        $this->setting = Cache::remember('app_settings', 3600, function () {
            return Settings::first();
        });

        // $this->printerIp = env('PRINTER_IP', '192.168.123.100');
        $this->printerIp = "XP-80C";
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

            // LOGIC PENTING:
            // Jika sync to production ENABLED -> ambil dari production SAJA
            // Jika sync to production DISABLED -> ambil dari lokal SAJA
            $lastNumber = 0;

            if ($this->productionApi->isEnabled()) {
                // Sync enabled: Ambil dari PRODUCTION saja (ignore local)
                try {
                    $lastQueueNumberProduction = $this->productionApi->getLastQueueNumber('ULT');
                    if ($lastQueueNumberProduction) {
                        $lastNumber = (int) substr($lastQueueNumberProduction, 3);
                    }
                } catch (\Exception $e) {
                    // Fallback ke local jika production gagal
                    Log::warning('Production API failed, using local', ['error' => $e->getMessage()]);
                    $lastQueueLocal = Queue::whereDate('created_at', $today)
                        ->orderByDesc('id')
                        ->value('number');
                    $lastNumber = $lastQueueLocal ? (int) substr($lastQueueLocal, 3) : 0;
                }
            } else {
                // Sync disabled: Ambil dari LOCAL saja
                $lastQueueLocal = Queue::whereDate('created_at', $today)
                    ->orderByDesc('id')
                    ->value('number');
                $lastNumber = $lastQueueLocal ? (int) substr($lastQueueLocal, 3) : 0;
            }

            // Generate nomor baru
            $nextNumber = $lastNumber + 1;
            $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // ANTI-DUPLIKAT: Cek dan hapus/skip nomor yang sudah ada
            // Cari nomor yang belum dipakai (baik di local maupun yang akan di-sync ke production)
            $maxAttempts = 100; // Prevent infinite loop
            $attempts = 0;
            
            while ($attempts < $maxAttempts) {
                $existingQueue = Queue::where('number', $queueNumber)
                    ->whereDate('created_at', $today)
                    ->first();

                if ($existingQueue) {
                    // Nomor sudah ada di local, increment dan coba lagi
                    $nextNumber++;
                    $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    $attempts++;
                } else {
                    // Nomor belum ada, aman untuk digunakan
                    break;
                }
            }
            
            if ($attempts >= $maxAttempts) {
                throw new \Exception('Tidak dapat menemukan nomor antrian yang tersedia');
            }

            // Create queue
            $queue = Queue::create([
                'number' => $queueNumber,
                'status' => 'waiting',
            ]);

            // Sync ke production (async - tidak block print)
            // Jalankan setelah response dikirim
            register_shutdown_function(function () use ($queue) {
                try {
                    if ($this->productionApi->isEnabled()) {
                        $this->productionApi->syncQueue([
                            'number' => $queue->number,
                            'counterid' => $queue->counterid,
                            'status' => $queue->status,
                            'called_at' => $queue->called_at,
                            'finished_at' => $queue->finished_at,
                        ]);
                    }
                } catch (\Exception $e) {
                    // Log only critical errors
                    Log::error('Sync queue failed', [
                        'number' => $queue->number,
                        'error' => $e->getMessage(),
                    ]);
                }
            });

            // Print struk
            try {
                // Set timeout yang lebih pendek untuk avoid hanging
                $connector = new WindowsPrintConnector($this->printerIp, $this->printerPort, 5); // 5 second timeout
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
                $printer->text($queue->number."\n");
                $printer->setTextSize(1, 1);
                $printer->setEmphasis(false);
                $printer->text(now()->format('d-m-Y H:i')."\n");
                $printer->text("-----------------------------\n");

                // Footer
                $printer->text("Terima kasih\n");
                $printer->feed(3);
                $printer->cut();
                $printer->close();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Struk berhasil dicetak',
                    'queue_number' => $queue->number,
                ]);

            } catch (\Exception $e) {
                // Print error - tetap buat queue tapi gagal print
                Log::error('Print failed', [
                    'queue' => $queue->number,
                    'error' => $e->getMessage(),
                    'printer_ip' => $this->printerIp,
                    'printer_port' => $this->printerPort,
                ]);

                // Return error tapi dengan status yang lebih informatif
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal mencetak struk: '.$e->getMessage(),
                    'queue_number' => $queue->number,
                    'detail' => 'Queue sudah dibuat, tapi printer gagal terkoneksi',
                ], 500);
            }

        } catch (\Exception $e) {
            // General error (database, dll)
            Log::error('Queue creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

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
            Log::warning('Logo print failed', ['error' => $e->getMessage()]);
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
            Log::error('Image optimization failed', ['error' => $e->getMessage()]);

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
