<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PJKegiatanController extends Controller
{
    public function index()
    {
        $limit = request()->query('limit', 5);
        $query = request()->query('query');

        $pj_kegiatan = \App\Models\PJKegiatan::where('nama_pj', 'like', '%' . $query . '%')
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('pj-kegiatan.index', compact('pj_kegiatan'));
    }

     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('pj-kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pj' => 'required|max:100',
        ], [
            'nama_pj.required' => 'Nama penanggung jawab harus diisi.',
            'nama_pj.max' => 'Nama penanggung jawab tidak boleh lebih dari 100 karakter.',
        ]);

        \App\Models\PJKegiatan::create($request->all());

        return back()->with('success', 'Penanggung jawab kegiatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pj_kegiatan = \App\Models\PJKegiatan::findOrFail($id);
        return view('pj-kegiatan.edit', compact('pj_kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pj' => 'required|max:100',
        ], [
            'nama_pj.required' => 'Nama penanggung jawab harus diisi.',
            'nama_pj.max' => 'Nama penanggung jawab tidak boleh lebih dari 100 karakter.',
        ]);

        $pj_kegiatan = \App\Models\PJKegiatan::findOrFail($id);
        $pj_kegiatan->update($request->all());

        return back()->with('success', 'Penanggung jawab kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pj_kegiatan = \App\Models\PJKegiatan::findOrFail($id);
        $pj_kegiatan->delete();

        return back()->with('success', 'Penanggung jawab kegiatan berhasil dihapus.');
    }  
}
