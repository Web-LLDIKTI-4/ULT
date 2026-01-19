<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TimKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tim-kerja.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\TimKerja::query()->orderBy('nama_tim');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'tim-kerja',
                    'accessName' => 'manage-tim-kerja',
                    'useDataAttribute' => true,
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
        return view('tim-kerja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tim' => 'required|max:100|unique:tim_kerja,nama_tim',
        ], [
            'nama_tim.required' => 'Nama tim harus diisi.',
            'nama_tim.max' => 'Nama tim tidak boleh lebih dari 100 karakter.',
            'nama_tim.unique' => 'Nama tim sudah ada.',
        ]);

        \App\Models\TimKerja::create($request->all());

        return back()->with('success', 'Tim kerja berhasil ditambahkan.');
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
        $tim_kerja = \App\Models\TimKerja::findOrFail($id);

        return view('tim-kerja.edit', compact('tim_kerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_tim' => 'required|max:100|unique:tim_kerja,nama_tim,'.$id,
        ], [
            'nama_tim.required' => 'Nama tim harus diisi.',
            'nama_tim.max' => 'Nama tim tidak boleh lebih dari 100 karakter.',
            'nama_tim.unique' => 'Nama tim sudah ada.',
        ]);

        $tim_kerja = \App\Models\TimKerja::findOrFail($id);
        $tim_kerja->update($request->all());

        return back()->with('success', 'Tim kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $tim_kerja = \App\Models\TimKerja::findOrFail($id);

            // Check related layanan informasi (many-to-many)
            if ($tim_kerja->pengaduan()->exists()) {
                return back()->with('error', 'Tim Kerja tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            // Check related layanan ULT (many-to-many)
            if ($tim_kerja->layanan_ult()->exists()) {
                return back()->with('error', 'Tim Kerja tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }

            $tim_kerja->delete();

            return back()->with('success', 'Tim Kerja berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Tim Kerja tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Tim Kerja.');
        }
    }
}
