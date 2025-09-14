<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengusulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $pengajuan = \App\Models\PengajuanAudiensi::where('userid', auth()->id())->orderBy('created_at', 'desc')->first();
        return view('pengusul.index', compact('pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function history()
    {
        $query = \App\Models\PengajuanAudiensi::where('userid', auth()->id());

        if ($search = request('query')) {
            $query->where(function($q) use ($search) {
            $q->where('perihal', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (request()->has('status') && in_array(request('status'), ['pending', 'approved', 'declined'])) {
            $query->where('status', request('status'));
        }

        $limit = request('limit', 5);
        $pengajuan = $query->paginate($limit);

        return view('pengusul.history.index', compact('pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengusul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'userid' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'perihal' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pelaksanaan' => 'required|string|in:daring,luring',
            'tempat_pertemuan' => $request->input('pelaksanaan') === 'daring' ? 'required|max:100' : 'nullable',
        ], [
            'userid.required' => 'User ID masih kosong.',
            'tanggal.required' => 'Tanggal masih kosong.',
            'perihal.required' => 'Perihal masih kosong.',
            'deskripsi.required' => 'Deskripsi masih kosong.',
            'pelaksanaan.required' => 'Pelaksanaan harus dipilih.',
            'tempat_pertemuan.required' => 'Tempat pertemuan masih kosong.',
            'tempat_pertemuan.max' => 'Tempat pertemuan maksimal 100 karakter.'
        ]);

        $pengajuan = \App\Models\PengajuanAudiensi::create([
            'userid' => $request->userid,
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'pelaksanaan' => $request->pelaksanaan,
            'tempat_pertemuan' => $request->tempat_pertemuan ?? '-',
        ]);

        return back()->with('success', 'Pengajuan berhasil dikirim.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
        return view('pengusul.history.detail', compact('pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
