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
        $setting = \App\Models\Settings::first();

        $events = [];
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::all();
        foreach ($jadwal_kegiatan as $appointment) {
            $events[] = [
                'title' => $appointment->nama_kegiatan . ' ('.$appointment->bersangkutan.')',
                'start' => $appointment->tanggal_kegiatan_mulai,
                'end' => $appointment->tanggal_kegiatan_selesai,
            ];
        }

        return view('jadwal-kegiatan.index', compact('setting', 'events'));
    }

    public function showAll()
    {
        $setting = \App\Models\Settings::first();

        $limit = request('limit', 5);
        $query = request('query');

        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('user')
            ->where('userid', auth()->id())
            ->when($query, function($q) use ($query) {
            $q->where('nama_kegiatan', 'like', '%' . $query . '%')
              ->orWhere('bersangkutan', 'like', '%' . $query . '%')
              ->orWhere('lokasi', 'like', '%' . $query . '%')
              ->orWhere('keterangan', 'like', '%' . $query . '%');
            })
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('jadwal-kegiatan.data-jadwal-kegiatan.index', compact('setting', 'jadwal_kegiatan'));
    }

    public function tampil()
    {
        $setting = \App\Models\Settings::first();

        $limit = request('limit', 5);
        $query = request('query');

        $events = [];
        $jadwal_kegiatan_today = \App\Models\JadwalKegiatan::whereDate('tanggal_kegiatan_mulai', today())->get();
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::all();
        foreach ($jadwal_kegiatan as $appointment) {
            $events[] = [
                'title' => $appointment->nama_kegiatan . ' ('.$appointment->bersangkutan.')',
                'start' => $appointment->tanggal_kegiatan_mulai,
                'end' => $appointment->tanggal_kegiatan_selesai,
            ];
        }
        return view('jadwal-kegiatan-tampil.index', compact('setting', 'events', 'jadwal_kegiatan', 'jadwal_kegiatan_today'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        $setting = \App\Models\Settings::first();
        $users = \App\Models\User::all();
        return view('jadwal-kegiatan.create', compact('setting', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_mulai' => 'required|date',
            'jadwal_selesai' => 'required|date|after_or_equal:jadwal_mulai',
            'nama_kegiatan' => 'required|max:100',
            'bersangkutan' => 'required|max:100',
            'lokasi' => 'required',
            'keterangan' => 'required',
        ], [
            'jadwal_mulai.required' => 'Jadwal mulai tidak boleh kosong.',
            'jadwal_selesai.required' => 'Jadwal selesai tidak boleh kosong.',
            'jadwal_selesai.after_or_equal' => 'Jadwal selesai harus setelah atau sama dengan jadwal mulai.',
            'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
            'bersangkutan.required' => 'Bersangkutan tidak boleh kosong.',
            'lokasi.required' => 'Lokasi tidak boleh kosong.',
            'keterangan.required' => 'Keterangan tidak boleh kosong.',
        ]);

        \App\Models\JadwalKegiatan::create([
            'userid' => auth()->id(),
            'tanggal_kegiatan_mulai' => $request->jadwal_mulai,
            'tanggal_kegiatan_selesai' => $request->jadwal_selesai,
            'nama_kegiatan' => $request->nama_kegiatan,
            'bersangkutan' => $request->bersangkutan,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('success', 'Jadwal kegiatan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $setting = \App\Models\Settings::first();
        $jadwal_kegiatan = \App\Models\JadwalKegiatan::with('user')->findOrFail($id);
        $users = \App\Models\User::all();
        return view('jadwal-kegiatan.edit', compact('setting', 'jadwal_kegiatan', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jadwal_mulai' => 'required|date',
            'jadwal_selesai' => 'required|date|after_or_equal:jadwal_mulai',
            'nama_kegiatan' => 'required|max:100',
            'bersangkutan' => 'required|max:100',
            'lokasi' => 'required',
            'keterangan' => 'required',
        ], [
            'jadwal_mulai.required' => 'Jadwal mulai tidak boleh kosong.',
            'jadwal_selesai.required' => 'Jadwal selesai tidak boleh kosong.',
            'jadwal_selesai.after_or_equal' => 'Jadwal selesai harus setelah atau sama dengan jadwal mulai.',
            'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
            'bersangkutan.required' => 'Bersangkutan tidak boleh kosong.',
            'lokasi.required' => 'Lokasi tidak boleh kosong.',
            'keterangan.required' => 'Keterangan tidak boleh kosong.',
        ]);

        $jadwal_kegiatan = \App\Models\JadwalKegiatan::findOrFail($id);
        $jadwal_kegiatan->update([
            'tanggal_kegiatan_mulai' => $request->jadwal_mulai,
            'tanggal_kegiatan_selesai' => $request->jadwal_selesai,
            'nama_kegiatan' => $request->nama_kegiatan,
            'bersangkutan' => $request->bersangkutan,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('success', 'Jadwal kegiatan berhasil diperbarui.');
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
