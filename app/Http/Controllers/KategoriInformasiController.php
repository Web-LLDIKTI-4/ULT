<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriInformasiController extends Controller
{
    public function index()
    {
        return view('kategori-informasi.index');
    }

    public function getData()
    {
        $query = \App\Models\KategoriInformasi::query()->orderBy('nama_kategori_informasi');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'kategori-informasi',
                    'accessName' => 'manage-kategori-informasi',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('kategori-informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_informasi' => 'required|max:100|unique:kategori_informasi,nama_kategori_informasi',
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 100 karakter.',
            'nama_kategori_informasi.unique' => 'Nama Kategori Informasi sudah ada.',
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
            'nama_kategori_informasi' => 'required|max:100|unique:kategori_informasi,nama_kategori_informasi,'.$id,
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 100 karakter.',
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
