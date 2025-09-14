<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class PrintAntrianController extends Controller
{
    public function index()
    {
        $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.print.index', compact('services'));
    }

    public function printStruk(Request $request)
    {
        $request->validate([
            'serviceid' => 'required|exists:services,id',
        ], [
            'serviceid.required' => 'Layanan harus dipilih.',
            'serviceid.exists' => 'Layanan tidak ditemukan.',
        ]);
        $service = \App\Models\Services::find($request->serviceid);
        // Ambil nomor terakhir (string), ekstrak angka di belakang prefix
        $lastQueue = \App\Models\Queue::where('serviceid', $service->id)
            ->whereDate('created_at', now()->format('Y-m-d'))
            ->orderByDesc('created_at')
            ->first();

        if ($lastQueue) {
            // Hilangkan prefix, ambil angka di belakang prefix
            $lastNumber = (int)substr($lastQueue->number, strlen($service->prefix));
        } else {
            $lastNumber = 0;
        }

        $queue = \App\Models\Queue::create([
            'serviceid' => $service->id,
            'number' => $service->prefix . str_pad(($lastNumber + 1), 3, '0', STR_PAD_LEFT),
            'status' => 'waiting',
        ]);
        return back()->with('success', 'Nomor antrian: ' . $queue->number);
        // try {
        //     // Ganti IP dan port sesuai printer thermal kamu
        //     $connector = new NetworkPrintConnector("192.168.123.100", 9100);
        //     $printer = new Printer($connector);

        //     $printer->setJustification(Printer::JUSTIFY_CENTER);

        //     // Judul utama
        //     $setting = (object)[
        //         'instansi' => 'Nama Instansi',
        //         'app_name' => 'Nama Aplikasi'
        //     ];
        //     $printer->setEmphasis(true);
        //     $printer->text($setting->instansi . "\n");
        //     $printer->setEmphasis(false);
        //     $printer->text($setting->app_name . "\n");

        //     $printer->text("-----------------------------\n");

        //     // Nomor Antrian
        //     $printer->setTextSize(1, 1);
        //     $printer->setEmphasis(true);
        //     $printer->text("NOMOR ANTRIAN\n");
        //     $printer->setTextSize(2, 2);
        //     $printer->text($queue->number . "\n");
        //     $printer->setTextSize(1, 1);
        //     $printer->setEmphasis(false);

        //     $printer->text($queue->created_at->format('d-m-Y H:i') . "\n");

        //     $printer->text("-----------------------------\n");

        //     // QR Info
        //     $printer->text("Scan QR code di bawah\n");
        //     $printer->text("untuk cek status antrian Anda\n");
        //     $printer->text("-----------------------------\n");

        //     // QR Code
        //     $printer->qrCode($statusUrl, Printer::QR_ECLEVEL_L, 6);
        //     $printer->feed();

        //     // Penutup
        //     $printer->text("Terima kasih\n");

        //     // Tambahan untuk potong kertas
        //     $printer->feed(3);
        //     $printer->cut();
        //     $printer->close();

        //     return response("
        //         <script>
        //             window.close();
        //             setTimeout(function () {
        //                 window.close();
        //             }, 3000);
        //         </script>
        //     ");
        // } catch (\Exception $e) {
        //     return response("Gagal mencetak: " . $e->getMessage(), 500);
        // }
    }
}
