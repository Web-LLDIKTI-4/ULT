<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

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

        $path = public_path() . '/images/Tut Wuri.png';
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('layanan-ult.tanda-terima', compact('tanda_terima', 'image'));
        return $pdf->stream('tanda_terima_' . $tanda_terima->nomor_surat . '.pdf');
    }
}
