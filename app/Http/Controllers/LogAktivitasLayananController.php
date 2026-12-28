<?php

namespace App\Http\Controllers;

class LogAktivitasLayananController extends Controller
{
    public function index()
    {
        $logPengaduan = \App\Models\LogPengaduan::with(['pengaduan'])->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->orderBy('created_at', 'desc')->get();
        $logLayananULT = \App\Models\LogLayananULT::with(['layanan_ult.klasifikasi_layanan', 'layanan_ult.standar_pelayanan'])->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->orderBy('created_at', 'desc')->get();

        return view('log-aktivitas.layanan.index', compact('logPengaduan', 'logLayananULT'));
    }
}
