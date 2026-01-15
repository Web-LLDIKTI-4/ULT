<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalKegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = [];
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::all();
        foreach ($jadwal_kegiatan as $appointment) {
            $events[] = [
                'title' => $appointment->nama_kegiatan.' ('.$appointment->pj_kegiatan->nama_pj.')',
                'start' => $appointment->tanggal,
                'end' => $appointment->tanggal,
            ];
        }

        return view('jadwal-kegiatan.index', compact('events'));
    }

    public function showAll()
    {
        return view('jadwal-kegiatan.data-jadwal-kegiatan.index');
    }

    public function getData()
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with(['user', 'pj_kegiatan'])
            ->orderByDesc('created_at');

        return datatables()->eloquent($jadwal_kegiatan)
            ->addIndexColumn()
            ->addColumn('tanggal', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y, H:i') . ' WIB';
            })
            ->addColumn('pj_kegiatan', function ($row) {
                return $row->pj_kegiatan->nama_pj ?? '-';
            })
            ->addColumn('keterangan', function ($row) {
                return $row->keterangan ?: '-';
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'jadwal-kegiatan',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-jadwal-kegiatan',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function tampil()
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('pj_kegiatan')
            ->where('tanggal', '>=', now()->startOfDay())
            ->where('tanggal', '<=', now()->endOfDay())
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('jadwal-kegiatan-tampil.index', compact('jadwal_kegiatan'));
    }

    public function getTampilData()
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('pj_kegiatan')
            ->where('tanggal', '>=', now()->startOfDay())
            ->where('tanggal', '<=', now()->endOfDay())
            ->orderBy('tanggal', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $jadwal_kegiatan
        ]);
    }

    public function show(string $id)
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('pj_kegiatan')->findOrFail($id);
        return view('jadwal-kegiatan.show', compact('jadwal_kegiatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = \App\Models\User::all();
        $pj_kegiatan = \App\Models\PJKegiatan::all();

        return view('jadwal-kegiatan.create', compact('users', 'pj_kegiatan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_kegiatan' => 'required|max:100',
            'pj_kegiatan' => 'required|exists:pj_kegiatan,id',
            'lokasi' => 'required',
        ], [
            'tanggal.required' => 'Tanggal tidak boleh kosong.',
            'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
            'pj_kegiatan.required' => 'PJ Kegiatan tidak boleh kosong.',
            'lokasi.required' => 'Lokasi tidak boleh kosong.',
        ]);

        \App\Models\JadwalKegiatan::create([
            'userid' => auth()->id(),
            'pjkegiatanid' => $request->pj_kegiatan,
            'tanggal' => $request->tanggal,
            'nama_kegiatan' => $request->nama_kegiatan,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan.data')->with('success', 'Jadwal kegiatan berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('pj_kegiatan')->findOrFail($id);
        $pj_kegiatan = \App\Models\PJKegiatan::all();

        return view('jadwal-kegiatan.edit', compact('jadwal_kegiatan', 'pj_kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_kegiatan' => 'required|max:100',
            'pj_kegiatan' => 'required|exists:pj_kegiatan,id',
            'lokasi' => 'required',
        ], [
            'tanggal.required' => 'Jadwal mulai tidak boleh kosong.',
            'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
            'pj_kegiatan.required' => 'PJ Kegiatan tidak boleh kosong.',
            'pj_kegiatan.exists' => 'PJ Kegiatan tidak valid.',
            'lokasi.required' => 'Lokasi tidak boleh kosong.',
        ]);

        $jadwal_kegiatan = \App\Models\JadwalKegiatan::findOrFail($id);
        $jadwal_kegiatan->update([
            'tanggal' => $request->tanggal,
            'nama_kegiatan' => $request->nama_kegiatan,
            'pj_kegiatan' => $request->pj_kegiatan,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan.data')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::findOrFail($id);
        $jadwal_kegiatan->delete();

        return back()->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }
}
