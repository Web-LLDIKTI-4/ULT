<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriInformasiController extends Controller
{
    public function index()
    {
        $kategori_informasi = \App\Models\KategoriInformasi::orderBy('created_at', 'desc')->get();

        return view('kategori-informasi.index', compact('kategori_informasi'));
    }

    public function create()
    {
        return view('kategori-informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_informasi' => 'required|string|max:255',
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 255 karakter.',
        ]);

        \App\Models\KategoriInformasi::create([
            'nama_kategori_informasi' => $request->nama_kategori_informasi,
        ]);

        return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori_informasi = \App\Models\KategoriInformasi::findOrFail($id);

        return view('kategori-informasi.edit', compact('kategori_informasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori_informasi' => 'required|string|max:255',
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 255 karakter.',
        ]);

        $kategori_informasi = \App\Models\KategoriInformasi::findOrFail($id);
        $kategori_informasi->update([
            'nama_kategori_informasi' => $request->nama_kategori_informasi,
        ]);

        return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori_informasi = \App\Models\KategoriInformasi::findOrFail($id);
        $kategori_informasi->delete();

        return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil dihapus.');
    }
}
