<?php

namespace App\Http\Controllers;

use App\Models\PJKegiatan;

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
        $query = PJKegiatan::query()->orderBy('nama_pj');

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

        PJKegiatan::create($request->all());

        auth()->user()->logPengguna($request, 'Tambah Penanggung Jawab Kegiatan', 'Menambahkan penanggung jawab kegiatan dengan nama: '.$request->nama_pj);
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
        $pj_kegiatan = PJKegiatan::findOrFail($id);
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

        $pj_kegiatan = PJKegiatan::findOrFail($id);
        $pj_kegiatan->update($request->all());
        auth()->user()->logPengguna($request, 'Memperbarui Penanggung Jawab Kegiatan', 'Memperbarui penanggung jawab kegiatan dengan nama: '.$request->nama_pj);

        return back()->with('success', 'Penanggung jawab kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $pj_kegiatan = PJKegiatan::findOrFail($id);

            // Check related jadwal kegiatan
            if ($pj_kegiatan->jadwal_kegiatan()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Penanggung Jawab Kegiatan', 'Gagal menghapus penanggung jawab kegiatan dengan nama: '.$pj_kegiatan->nama_pj.' karena masih digunakan oleh data jadwal kegiatan.');
                return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Penanggung Jawab Kegiatan tidak dapat dihapus karena masih digunakan oleh data jadwal kegiatan.');
            }

            auth()->user()->logPengguna($request, 'Hapus Penanggung Jawab Kegiatan', 'Menghapus penanggung jawab kegiatan dengan nama: '.$pj_kegiatan->nama_pj);
            $pj_kegiatan->delete();
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('success', 'Penanggung Jawab Kegiatan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Penanggung Jawab Kegiatan', 'Gagal menghapus penanggung jawab kegiatan dengan nama: '.$pj_kegiatan->nama_pj.' karena masih memiliki data terkait.');
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Penanggung Jawab Kegiatan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Penanggung Jawab Kegiatan', 'Gagal menghapus penanggung jawab kegiatan dengan nama: '.$pj_kegiatan->nama_pj.' karena terjadi kesalahan.');
            return redirect()->route('penanggung-jawab-kegiatan.index')->with('error', 'Terjadi kesalahan saat menghapus Penanggung Jawab Kegiatan.');
        }
    }  
}
