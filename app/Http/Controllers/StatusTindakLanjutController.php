<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusTindakLanjutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('status-tindaklanjut.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\StatusTindakLanjut::query()->orderBy('nama_status_tindaklanjut');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'status-tindaklanjut',
                    'accessName' => 'manage-status-tindaklanjut',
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
        return view('status-tindaklanjut.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_status_tindaklanjut' => 'required|max:100|unique:status_tindaklanjut,nama_status_tindaklanjut',
        ], [
            'nama_status_tindaklanjut.required' => 'Nama status Tindaklanjut harus diisi.',
            'nama_status_tindaklanjut.max' => 'Nama status Tindaklanjut tidak boleh lebih dari 100 karakter.',
            'nama_status_tindaklanjut.unique' => 'Nama status Tindaklanjut sudah ada.',
        ]);

        \App\Models\StatusTindakLanjut::create($request->all());

        return back()->with('success', 'Status Tindaklanjut created successfully.');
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
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::findOrFail($id);

        return view('status-tindaklanjut.edit', compact('status_tindaklanjut'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_status_tindaklanjut' => 'required|max:100|unique:status_tindaklanjut,nama_status_tindaklanjut,'.$id,
        ], [
            'nama_status_tindaklanjut.required' => 'Nama status Tindaklanjut harus diisi.',
            'nama_status_tindaklanjut.max' => 'Nama status Tindaklanjut tidak boleh lebih dari 100 karakter.',
            'nama_status_tindaklanjut.unique' => 'Nama status Tindaklanjut sudah ada.',
        ]);

        $status_tindaklanjut = \App\Models\StatusTindakLanjut::findOrFail($id);
        $status_tindaklanjut->update($request->all());

        return back()->with('success', 'Status Tindaklanjut updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $status_tindaklanjut = \App\Models\StatusTindakLanjut::findOrFail($id);

            // Check related layanan ULT
            if ($status_tindaklanjut->pengaduan()->exists()) {
                return back()->with('error', 'Status Tindaklanjut tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            $status_tindaklanjut->delete();

            return back()->with('success', 'Status Tindaklanjut berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Status Tindaklanjut tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Status Tindaklanjut.');
        }
    }
}
