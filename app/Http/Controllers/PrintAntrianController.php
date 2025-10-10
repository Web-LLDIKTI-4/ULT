<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;

use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;

class PrintAntrianController extends Controller
{
    public function index()
    {
        // $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index');
    }

    /**
     * Resize dan optimize gambar untuk printer thermal
     */
    private function optimizeImageForThermalPrint($imagePath, $maxWidth = 200)
    {
        try {
            // Buat temporary file untuk gambar yang sudah dioptimasi
            $tempPath = storage_path('app/temp_logo_' . time() . '.png');
            
            // Load gambar
            $imageInfo = getimagesize($imagePath);
            $mime = $imageInfo['mime'];
            
            switch ($mime) {
                case 'image/jpeg':
                    $source = imagecreatefromjpeg($imagePath);
                    break;
                case 'image/png':
                    $source = imagecreatefrompng($imagePath);
                    break;
                case 'image/gif':
                    $source = imagecreatefromgif($imagePath);
                    break;
                default:
                    return null;
            }
            
            // Get original dimensions
            $originalWidth = imagesx($source);
            $originalHeight = imagesy($source);
            
            // Calculate new dimensions
            if ($originalWidth > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = ($originalHeight * $maxWidth) / $originalWidth;
            } else {
                $newWidth = $originalWidth;
                $newHeight = $originalHeight;
            }
            
            // Create new image
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG
            if ($mime == 'image/png') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            } else {
                // For JPG, fill with white background
                $white = imagecolorallocate($resized, 255, 255, 255);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $white);
            }
            
            // Copy and resize
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
            
            // Save as PNG
            imagepng($resized, $tempPath);
            
            // Clean up
            imagedestroy($source);
            imagedestroy($resized);
            
            return $tempPath;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function printStruk(Request $request)
    {
        // If it's a GET request, redirect to the print page
        if ($request->isMethod('GET')) {
            return redirect()->route('antrian.print.index');
        }

        $setting = Settings::first();

        // Ambil nomor terakhir (string), ekstrak angka di belakang prefix
        $lastQueue = \App\Models\Queue::whereDate('created_at', now()->format('Y-m-d'))
            ->orderByDesc('created_at')
            ->first();

        if ($lastQueue) {
            // Hilangkan prefix, ambil angka di belakang prefix
            $lastNumber = (int)substr($lastQueue->number, 3); // 'ULT' prefix length = 3
        } else {
            $lastNumber = 0;
        }

        $queue = \App\Models\Queue::create([
            'number' => 'ULT' . str_pad(($lastNumber + 1), 3, '0', STR_PAD_LEFT),
            'status' => 'waiting',
        ]);

        // URL status antrian (ganti sesuai kebutuhan)
        $statusUrl = route('antrian.status', ['id' => $queue->id]);

        try {
            // Ganti IP dan port sesuai printer thermal kamu
            $connector = new WindowsPrintConnector("XP-80C");
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);

            // Cek apakah ada logo di settings atau gunakan file logo default
            $logoPath = null;
            if ($setting && $setting->logo && file_exists(public_path('storage/' . $setting->logo))) {
                // Jika ada setting logo, ambil dari storage
                $logoPath = public_path('storage/' . $setting->logo);
            } elseif ($setting) {
                // Jika setting ada tapi tidak ada logo, ambil dari public/images/
                if (file_exists(public_path('images/logo.png'))) {
                    $logoPath = public_path('images/logo.png');
                } elseif (file_exists(public_path('images/logo.jpg'))) {
                    $logoPath = public_path('images/logo.jpg');
                } elseif (file_exists(public_path('images/logo.gif'))) {
                    $logoPath = public_path('images/logo.gif');
                }
            } else {
                // Jika setting null, ambil dari public/images/default/
                if (file_exists(public_path('images/default/logo.png'))) {
                    $logoPath = public_path('images/default/logo.png');
                } elseif (file_exists(public_path('images/default/logo.jpg'))) {
                    $logoPath = public_path('images/default/logo.jpg');
                } elseif (file_exists(public_path('images/default/logo.gif'))) {
                    $logoPath = public_path('images/default/logo.gif');
                }
            }

            // Print logo jika ada, jika tidak gunakan text
            if ($logoPath) {
                try {
                    // Optimize gambar untuk printer thermal
                    $optimizedPath = $this->optimizeImageForThermalPrint($logoPath, 200);
                    
                    if ($optimizedPath && file_exists($optimizedPath)) {
                        $logo = EscposImage::load($optimizedPath, false);
                        $printer->graphics($logo);
                        $printer->feed();
                        
                        // Hapus file temporary
                        unlink($optimizedPath);
                    } else {
                        // Jika optimasi gagal, coba load langsung
                        $logo = EscposImage::load($logoPath, false);
                        $printer->graphics($logo);
                        $printer->feed();
                    }
                } catch (\Exception $logoException) {
                    // Jika gagal load logo, fallback ke text
                    $printer->setEmphasis(true);
                    $printer->text(($setting ? $setting->instansi : 'INSTANSI') . "\n");
                    $printer->setEmphasis(false);
                }
            } else {
                // Fallback ke text jika tidak ada logo
                $printer->setEmphasis(true);
                $printer->text(($setting ? $setting->instansi : 'INSTANSI') . "\n");
                $printer->setEmphasis(false);
            }

            $printer->text(($setting ? $setting->app_name : 'SISTEM ANTRIAN') . "\n");

            $printer->text("-----------------------------\n");

            // Nomor Antrian
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(true);
            $printer->text("NOMOR ANTRIAN\n");
            $printer->setTextSize(2, 2);
            $printer->text($queue->number . "\n");
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);

            $printer->text(now()->format('d-m-Y H:i') . "\n");

            $printer->text("-----------------------------\n");

            // QR Info
            $printer->text("Scan QR code di bawah\n");
            $printer->text("untuk cek status antrian Anda\n");
            $printer->text("-----------------------------\n");

            // QR Code
            $printer->qrCode($statusUrl, Printer::QR_ECLEVEL_L, 6);
            $printer->feed();

            // Penutup
            $printer->text("Terima kasih\n");

            // Tambahan untuk potong kertas
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return response()->json(['status' => 'success', 'message' => 'Berhasil mencetak antrian']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal print: ' . $e->getMessage()], 500);
        }
    }

    public function testPrint() {
        try {
            // Ganti path file sesuai dengan device printer di sistem Anda
            // Contoh di Linux: '/dev/usb/lp0', di Windows: 'LPT1:' atau 'php://stdout' untuk testing
            $filePath = 'XP-80C'; // Atau 'php://stdout' untuk simulasi

            $connector = new WindowsPrintConnector($filePath);
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("=== TEST PRINT ===\n");
            $printer->feed(2);
            $printer->cut();

            $printer->close();
            return response("Print berhasil!");
        } catch (\Exception $e) {
            return response("Gagal print: " . $e->getMessage(), 500);
        }
    }
}
