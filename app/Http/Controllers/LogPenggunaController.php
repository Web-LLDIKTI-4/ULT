<?php

namespace App\Http\Controllers;

use App\Models\LogPengguna;
use Yajra\DataTables\Facades\DataTables;

class LogPenggunaController extends Controller
{
    public function index()
    {
        return view('log-pengguna.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = LogPengguna::with('user')->orderByDesc('created_at');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('nama_pengguna', function ($row) {
                return $row->user->name ?? 'Anonymous';
            })
            ->editColumn('aktivitas', function ($row) {
                return $row->aktivitas ?? '-';
            })
            ->editColumn('ip_address', function ($row) {
                return $row->ip_address ?? '-';
            })
            ->editColumn('lokasi', function ($row) {
                return $row->lokasi ?? '-';
            })
            ->editColumn('waktu', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y, H:i').' WIB';
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'log-pengguna',
                    'accessName' => 'manage-log-pengguna',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $log = LogPengguna::with('user')->findOrFail($id);

        return view('log-pengguna.show', compact('log'));
    }
}
