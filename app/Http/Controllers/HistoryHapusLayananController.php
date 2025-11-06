<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryHapusLayananController extends Controller
{
    public function index()
    {
        $history = \App\Models\HistoryHapusLayanan::with('user')->orderBy('tanggal_hapus', 'desc')->get();
        return view('history-hapus-layanan.index', compact('history'));
    }

    public function show($id)
    {
        $history = \App\Models\HistoryHapusLayanan::with('user')->findOrFail($id);
        return view('history-hapus-layanan.show', compact('history'));
    }
}
