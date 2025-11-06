<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogAktivitasLayananController extends Controller
{
    public function index()
    {
        $logPengaduan = \App\Models\LogPengaduan::with(['pengaduan'])->orderBy('created_at', 'desc')->get();
        $logLayananULT = \App\Models\LogLayananULT::with(['layanan_ult'])->orderBy('created_at', 'desc')->get();

        return view('log-aktivitas.layanan.index', compact('logPengaduan', 'logLayananULT'));
    }
}
