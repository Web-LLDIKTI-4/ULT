<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;

use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;

class PrintAntrianController extends Controller
{
    public function index()
    {
        // $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index');
    }

    public function printStruk(Request $request)
    {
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

            $printer->setEmphasis(true);
            $printer->text($setting->instansi . "\n");
            $printer->setEmphasis(false);
            $printer->text($setting->app_name . "\n");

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
