<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Settings;

class TandaTerimaController extends Controller
{
    public function show(string $id)
    {
        $tanda_terima = \App\Models\TandaTerima::with([
            'layananULT',
            'layananULT.user',
            'layananULT.klasifikasi_layanan',
            'layananULT.tim_kerja'
        ])->where('layananultid', $id)->first();

        if (!$tanda_terima) {
            return redirect()->route('ult.index')->with('error', 'Tanda Terima tidak ditemukan.');
        }

        $image = null;
        $defaultStempel = null;
        $stempelImage = null;

        // Ambil settings sekali saja
        $settings = Settings::first();

        $path = public_path('/images/default/Tut Wuri.png');
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $stempelDefaultPath = public_path('/images/default/cap.png');
        if (file_exists($stempelDefaultPath)) {
            $type = pathinfo($stempelDefaultPath, PATHINFO_EXTENSION);
            $data = file_get_contents($stempelDefaultPath);
            $defaultStempel = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // Jika cap_stempel ada dan file-nya ada, gunakan itu; jika tidak, fallback ke default
        if ($settings && !empty($settings->cap_stempel)) {
            $stempelPath = public_path('/images/' . ltrim($settings->cap_stempel, '/'));
            if (file_exists($stempelPath)) {
                $type = pathinfo($stempelPath, PATHINFO_EXTENSION);
                $data = file_get_contents($stempelPath);
                $stempelImage = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }
        
        // Fallback ke default bila null atau file tidak ditemukan
        if (!$stempelImage) {
            $stempelImage = $defaultStempel;
        }

        // Load signature font path
        $signatureFontPath = public_path('fonts/Signature.ttf');

        $pdf = Pdf::loadView('layanan-ult.tanda-terima', [
            'setting'           => $settings,
            'tanda_terima'      => $tanda_terima,
            'image'             => $image,
            'defaultStempel'    => $defaultStempel,
            'stempelImage'      => $stempelImage,
            'signatureFontPath' => $signatureFontPath,
        ]);
        
        // Set font cache untuk DomPDF
        $pdf->getDomPDF()->getOptions()->set('fontCache', storage_path('fonts'));
        $pdf->getDomPDF()->getOptions()->set('isRemoteEnabled', true);
        
        $filename = strtolower(str_replace(' ', '', $tanda_terima->layananULT->nama)) . '_' . \Carbon\Carbon::parse($tanda_terima->layananULT->tanggal)->translatedFormat('d-m-Y') . '.pdf';
        return $pdf->stream($filename);
    }
}
