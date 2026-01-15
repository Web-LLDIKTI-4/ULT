<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryHapusLayananController extends Controller
{
    public function index()
    {
        return view('history-hapus-layanan.index');
    }

    public function getData()
    {
        $history = \App\Models\HistoryHapusLayanan::with('user')
            ->orderBy('tanggal_hapus', 'desc');

        return datatables()->eloquent($history)
            ->addIndexColumn()
            ->addColumn('nama_operator', function ($row) {
                return $row->user->name ?? '-';
            })
            ->addColumn('tanggal_layanan', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal_layanan)->translatedFormat('d F Y, H:i') . ' WIB';
            })
            ->addColumn('tanggal_hapus', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal_hapus)->translatedFormat('d F Y, H:i') . ' WIB';
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'history-hapus-layanan',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-history-hapus-layanan',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show($id)
    {
        $history = \App\Models\HistoryHapusLayanan::with('user')->findOrFail($id);
        return view('history-hapus-layanan.show', compact('history'));
    }
}
