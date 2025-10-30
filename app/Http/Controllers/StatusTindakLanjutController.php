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
        $status_tindak_lanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        return view('status-tindaklanjut.index', compact('status_tindak_lanjut'));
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
            'nama_status_tindaklanjut' => 'required|max:100|unique:status_tindak_lanjut,nama_status_tindaklanjut'
        ], [
            'nama_status_tindaklanjut.required' => 'Nama status Tindaklanjut harus diisi.',
            'nama_status_tindaklanjut.max' => 'Nama status Tindaklanjut tidak boleh lebih dari 100 karakter.',
            'nama_status_tindaklanjut.unique' => 'Nama status Tindaklanjut sudah ada.'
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
            'nama_status_tindaklanjut' => 'required|max:100|unique:status_tindak_lanjut,nama_status_tindaklanjut,'.$id
        ], [
            'nama_status_tindaklanjut.required' => 'Nama status Tindaklanjut harus diisi.',
            'nama_status_tindaklanjut.max' => 'Nama status Tindaklanjut tidak boleh lebih dari 100 karakter.',
            'nama_status_tindaklanjut.unique' => 'Nama status Tindaklanjut sudah ada.'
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
        $status_tindak_lanjut = \App\Models\StatusTindakLanjut::findOrFail($id);
        $status_tindak_lanjut->delete();

        return back()->with('success', 'Status Tindaklanjut deleted successfully.');
    }
}
