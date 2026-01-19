<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JenisLayananController extends Controller
{
    public function index()
    {
        return view('jenis-layanan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\JenisLayanan::query()->orderBy('nama_layanan');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'jenis-layanan',
                    'accessName' => 'manage-jenis-layanan',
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
        return view('jenis-layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
        ], [
            'nama_layanan.required' => 'Nama layanan harus diisi.',
            'nama_layanan.max' => 'Nama layanan tidak boleh lebih dari 100 karakter.',
        ]);

        \App\Models\JenisLayanan::create($request->all());

        return redirect()->route('jenis-layanan.index')->with('success', 'Jenis layanan berhasil ditambahkan.');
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
        $jenis_layanan = \App\Models\JenisLayanan::findOrFail($id);

        return view('jenis-layanan.edit', compact('jenis_layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
        ], [
            'nama_layanan.required' => 'Nama layanan harus diisi.',
            'nama_layanan.max' => 'Nama layanan tidak boleh lebih dari 100 karakter.',
        ]);

        $jenis_layanan = \App\Models\JenisLayanan::findOrFail($id);
        $jenis_layanan->update($request->all());

        return redirect()->route('jenis-layanan.index')->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $jenis_layanan = \App\Models\JenisLayanan::findOrFail($id);

            // Check related layanan ULT
            if ($jenis_layanan->layanan_ult()->exists()) {
                return back()->with('error', 'Jenis Layanan tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
            }

            $jenis_layanan->delete();

            return back()->with('success', 'Jenis Layanan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Jenis Layanan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Jenis Layanan.');
        }
    }
}
