<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalKegiatanPimpinanController extends Controller
{
    public function index()
    {
        $jadwal_kegiatan_pimpinan = [];

        if (auth()->user()->id != 1) {
            $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::where('userid', auth()->user()->id)->orderBy('created_at', 'desc')->get();
        } else {
            $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::orderBy('created_at', 'desc')->get();
        }

        return view('jadwal-kegiatan-pimpinan.index', compact('jadwal_kegiatan_pimpinan'));
    }

    public function show(string $id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);

        return view('jadwal-kegiatan-pimpinan.show', compact('jadwal_kegiatan_pimpinan'));
    }

    public function create()
    {
        return view('jadwal-kegiatan-pimpinan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'tanggal' => 'required',
            'lokasi' => 'required',
        ], [
            'nama_kegiatan.required' => 'Nama Kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama Kegiatan maksimal 255 karakter.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'lokasi.required' => 'Lokasi wajib diisi.',
        ]);

        \App\Models\JadwalKegiatanPimpinan::create([
            'userid' => auth()->user()->id,
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);

        return view('jadwal-kegiatan-pimpinan.edit', compact('jadwal_kegiatan_pimpinan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'tanggal' => 'required',
            'lokasi' => 'required',
        ], [
            'nama_kegiatan.required' => 'Nama Kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama Kegiatan maksimal 255 karakter.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'lokasi.required' => 'Lokasi wajib diisi.',
        ]);

        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);
        $jadwal_kegiatan_pimpinan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);
        $jadwal_kegiatan_pimpinan->delete();

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil dihapus.');
    }
}
