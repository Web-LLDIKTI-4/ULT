<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Settings;
use Illuminate\Http\Request;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;
use App\Services\ProductionApiClient;
use Illuminate\Support\Facades\Log;

class PrintAntrianController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient();
    }

    public function index()
    {
        // $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index');
    }

    public function printStruk(Request $request)
    {
        $setting = Settings::first();
        
        // Buat nomor antrian baru
        // Cek dari lokal untuk nomor terakhir
        $lastQueueLocal = Queue::whereDate('created_at', now()->format('Y-m-d'))
            ->orderByDesc('created_at')
            ->first();

        $lastNumberLocal = $lastQueueLocal ? (int) substr($lastQueueLocal->number, 3) : 0;
        
        // Cek juga dari production via API
        $lastNumberProduction = 0;
        if ($this->productionApi->isEnabled()) {
            try {
                $lastQueueNumberProduction = $this->productionApi->getLastQueueNumber('ULT');
                
                if ($lastQueueNumberProduction) {
                    $lastNumberProduction = (int) substr($lastQueueNumberProduction, 3);
                }
            } catch (\Exception $e) {
                Log::warning('Failed to check production queue: ' . $e->getMessage());
            }
        }

        // Gunakan nomor terbesar antara lokal dan production
        $lastNumber = max($lastNumberLocal, $lastNumberProduction);

        $queue = Queue::create([
            'number' => 'ULT'.str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT),
            'status' => 'waiting',
        ]);

        // ✅ MANUAL SYNC ke production (hanya saat print struk)
        try {
            if ($this->productionApi->isEnabled()) {
                $synced = $this->productionApi->syncQueue([
                    'number' => $queue->number,
                    'counterid' => $queue->counterid,
                    'status' => $queue->status,
                    'called_at' => $queue->called_at,
                    'finished_at' => $queue->finished_at,
                ]);
                
                if ($synced) {
                    Log::info('✅ Queue printed and synced to production', ['number' => $queue->number]);
                } else {
                    Log::warning('⚠️ Queue printed but sync to production failed', ['number' => $queue->number]);
                }
            }
        } catch (\Exception $e) {
            Log::error('❌ Failed to sync queue after print', [
                'number' => $queue->number,
                'error' => $e->getMessage()
            ]);
        }

        $statusUrl = route('antrian.status', ['id' => $queue->id]);

        try {
            // 🔌 Hubungkan ke printer via IP LAN
            $connector = new NetworkPrintConnector(env('PRINTER_IP'), 9100);
            $printer = new Printer($connector);

            // 🖼️ Cetak logo

            // if (! $optimized || ! file_exists($optimized)) {
            //     return response()->json(['error' => 'Optimasi gagal, file tidak ditemukan'], 500);
            // }

            $logoPath = $setting->logo
                ? public_path('images/'.$setting->logo)
                : public_path('images/default/logo.png');
            $optimized = $this->optimizeImageForThermalPrint($logoPath, 300);
            if (! $optimized || ! file_exists($optimized)) {
                return response()->json(['error' => 'Optimasi gagal, file tidak ditemukan'], 500);
            }
            $logo = EscposImage::load($optimized, false);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->bitImage($logo);
            $printer->feed();

            // 📝 Info Aplikasi / Instansi
            $setting = Settings::first();
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text(($setting->instansi ?? 'INSTANSI')."\n");
            $printer->setEmphasis(false);
            $printer->text(($setting->app_name ?? 'SISTEM ANTRIAN')."\n");
            $printer->text("-----------------------------\n");

            // 🧍 Nomor Antrian
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(true);
            $printer->text("NOMOR ANTRIAN\n");
            $printer->setTextSize(2, 2);
            $printer->text($queue->number."\n");
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            $printer->text(now()->format('d-m-Y H:i')."\n");
            $printer->text("-----------------------------\n");

            // 📱 QR Code
            $printer->text("Scan QR untuk cek status\n");
            $printer->qrCode($statusUrl, Printer::QR_ECLEVEL_L, 6);
            $printer->feed();

            // ✂️ Potong
            $printer->text("Terima kasih\n");
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return response()->json(['status' => 'success', 'message' => '✅ Struk berhasil dicetak']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => '❌ Gagal print: '.$e->getMessage()], 500);
        }
    }

    private function optimizeImageForThermalPrint($imagePath, $maxWidth = 200)
    {
        // Sederhana: resize & simpan ulang sebagai PNG
        $imageInfo = getimagesize($imagePath);
        $mime = $imageInfo['mime'];

        switch ($mime) {
            case 'image/jpeg':
                $src = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $src = imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $src = imagecreatefromgif($imagePath);
                break;
            default:
                return $imagePath;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        $newW = $origW > $maxWidth ? $maxWidth : $origW;
        $newH = ($origH * $newW) / $origW;

        $resized = imagecreatetruecolor($newW, $newH);
        $white = imagecolorallocate($resized, 255, 255, 255);
        imagefilledrectangle($resized, 0, 0, $newW, $newH, $white);
        imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        $temp = storage_path('app/logo_'.time().'.png');
        imagepng($resized, $temp);

        imagedestroy($src);
        imagedestroy($resized);

        return $temp;
    }
}
