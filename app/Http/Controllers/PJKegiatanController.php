<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PJKegiatanController extends Controller
{
    public function index()
    {
        return view('pj-kegiatan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\PJKegiatan::query()->orderBy('nama_pj');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'penanggung-jawab-kegiatan',
                    'accessName' => 'manage-penanggung-jawab-kegiatan',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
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
            'nama_pj' => 'required|max:100|unique:pj_kegiatan,nama_pj',
        ], [
            'nama_pj.required' => 'Nama penanggung jawab harus diisi.',
            'nama_pj.max' => 'Nama penanggung jawab tidak boleh lebih dari 100 karakter.',
            'nama_pj.unique' => 'Nama penanggung jawab sudah ada.',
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
            'nama_pj' => 'required|max:100|unique:pj_kegiatan,nama_pj,'.$id,
        ], [
            'nama_pj.required' => 'Nama penanggung jawab harus diisi.',
            'nama_pj.max' => 'Nama penanggung jawab tidak boleh lebih dari 100 karakter.',
            'nama_pj.unique' => 'Nama penanggung jawab sudah ada.',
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
        try {
            $pj_kegiatan = \App\Models\PJKegiatan::findOrFail($id);

            // Check related jadwal kegiatan
            if ($pj_kegiatan->jadwal_kegiatan()->exists()) {
                return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Penanggung Jawab Kegiatan tidak dapat dihapus karena masih digunakan oleh data jadwal kegiatan.');
            }

            $pj_kegiatan->delete();
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('success', 'Penanggung Jawab Kegiatan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Penanggung Jawab Kegiatan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Terjadi kesalahan saat menghapus Penanggung Jawab Kegiatan.');
        }
    }  
}
