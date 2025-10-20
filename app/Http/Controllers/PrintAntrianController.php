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

        $this->printerIp = env('PRINTER_IP', '192.168.123.100');
        $this->printerPort = env('PRINTER_PORT', 9100);
    }

    public function index()
    {
        // $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index');
    }

    public function printStruk(Request $request)
    {
        // Generate queue number dengan query yang lebih efisien
        $today = now()->format('Y-m-d');

        // Optimasi: select only number, tidak ambil semua kolom
        $lastQueueLocal = Queue::whereDate('created_at', $today)
            ->orderByDesc('id')
            ->value('number');

        $lastNumberLocal = $lastQueueLocal ? (int) substr($lastQueueLocal, 3) : 0;

        // Cek production via API (non-blocking jika gagal)
        $lastNumberProduction = 0;
        if ($this->productionApi->isEnabled()) {
            try {
                $lastQueueNumberProduction = $this->productionApi->getLastQueueNumber('ULT');
                if ($lastQueueNumberProduction) {
                    $lastNumberProduction = (int) substr($lastQueueNumberProduction, 3);
                }
            } catch (\Exception $e) {
                // Silent fail - production check tidak critical
            }
        }

        // Generate nomor baru
        $nextNumber = max($lastNumberLocal, $lastNumberProduction) + 1;
        $queueNumber = 'ULT'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Create queue
        $queue = Queue::create([
            'number' => $queueNumber,
            'status' => 'waiting',
        ]);

        $statusUrl = route('antrian.status', ['id' => $queue->id]);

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
            $connector = new NetworkPrintConnector($this->printerIp, $this->printerPort);
            $printer = new Printer($connector);

            // Print logo (dengan cache)
            $this->printLogo($printer);

            // Print header
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text(($this->setting->instansi_singkatan ?? 'INSTANSI')."\n");
            $printer->setEmphasis(false);
            $printer->text(($this->setting->app_name_singkatan ?? 'SISTEM ANTRIAN')."\n");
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

            // QR Code (optional - bisa disable untuk speed)
            if (env('PRINT_QR_CODE', true)) {
                $printer->text("Scan QR untuk cek status\n");
                $printer->qrCode($statusUrl, Printer::QR_ECLEVEL_L, 6);
                $printer->feed();
            }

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
            // Log error untuk debugging
            Log::error('Print failed', [
                'queue' => $queue->number,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mencetak struk',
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
            // Cache optimized logo untuk reuse
            $cacheKey = 'thermal_logo_'.md5($logoPath.filemtime($logoPath));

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
            if ($origW <= $maxWidth) {
                imagedestroy($src);

                return $imagePath; // No need to resize
            }

            $newW = $maxWidth;
            $newH = (int) (($origH * $newW) / $origW);

            // Create resized image
            $resized = imagecreatetruecolor($newW, $newH);
            $white = imagecolorallocate($resized, 255, 255, 255);
            imagefilledrectangle($resized, 0, 0, $newW, $newH, $white);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

            // Save to persistent cache file (bukan temp)
            $cacheDir = storage_path('app/logo_cache');
            if (! is_dir($cacheDir)) {
                mkdir($cacheDir, 0755, true);
            }

            $cachedFile = $cacheDir.'/logo_'.md5($imagePath).'.png';
            imagepng($resized, $cachedFile);

            // Cleanup
            imagedestroy($src);
            imagedestroy($resized);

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
        Cache::flush(); // atau Cache::tags(['printer'])->flush() jika pakai tags

        // Hapus cached logo files
        $cacheDir = storage_path('app/logo_cache');
        if (is_dir($cacheDir)) {
            array_map('unlink', glob("$cacheDir/*"));
        }
    }
}
