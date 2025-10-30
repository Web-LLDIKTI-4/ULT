<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NamaPenerimaBerkasController extends Controller
{
    public function index()
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::orderBy('nama_penerima')->get();
        return view('nama-penerima-berkas.index', compact('namaPenerimaBerkas'));
    }

    public function create()
    {
        return view('nama-penerima-berkas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|max:100|unique:nama_penerima_berkas,nama_penerima',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max' => 'Nama penerima maksimal 100 karakter.',
            'nama_penerima.unique' => 'Nama penerima sudah ada.',
        ]);

        \App\Models\NamaPenerimaBerkas::create([
            'nama_penerima' => $request->nama_penerima,
        ]);

        return redirect()->route('nama-penerima-berkas.index')->with('success', 'Nama penerima berkas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::findOrFail($id);
        return view('nama-penerima-berkas.edit', compact('namaPenerimaBerkas'));
    }

    public function update($id, Request $request)
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::findOrFail($id);

        $request->validate([
            'nama_penerima' => 'required|max:100|unique:nama_penerima_berkas,nama_penerima,'.$id,
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max' => 'Nama penerima maksimal 100 karakter.',
            'nama_penerima.unique' => 'Nama penerima sudah ada.',
        ]);

        $namaPenerimaBerkas->update([
            'nama_penerima' => $request->nama_penerima,
        ]);

        return redirect()->route('nama-penerima-berkas.index')->with('success', 'Nama penerima berkas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::findOrFail($id);
        $namaPenerimaBerkas->delete();

        return redirect()->route('nama-penerima-berkas.index')->with('success', 'Nama penerima berkas berhasil dihapus.');
    }
}
