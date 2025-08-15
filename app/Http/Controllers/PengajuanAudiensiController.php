<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengajuanAudiensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();
        $pengajuan = \App\Models\PengajuanAudiensi::with('user')->orderByDesc('created_at')->first();
        return view('pengusul.index', compact('setting', 'pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function history()
    {
        $setting = \App\Models\Settings::first();
        $query = \App\Models\PengajuanAudiensi::where('userid', auth()->id());

        if ($search = request('query')) {
            $query->where(function($q) use ($search) {
            $q->where('perihal', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $limit = request('limit', 10);
        $pengajuan = $query->paginate($limit);

        return view('pengusul.history.index', compact('setting', 'pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        return view('pengusul.pengajuan.create', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'userid' => 'required|exists:users,id',
            'tanggal_pertemuan' => 'required|date',
            'waktu_pertemuan_start' => 'required|date_format:H:i',
            'waktu_pertemuan_end' => 'required|date_format:H:i',
            'perihal' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ], [
            'userid.required' => 'User ID masih kosong.',
            'tanggal_pertemuan.required' => 'Tanggal pertemuan masih kosong.',
            'waktu_pertemuan_start.required' => 'Waktu mulai pertemuan masih kosong.',
            'waktu_pertemuan_end.required' => 'Waktu selesai pertemuan masih kosong.',
            'perihal.required' => 'Perihal masih kosong.',
            'deskripsi.required' => 'Deskripsi masih kosong.',
        ]);

        \App\Models\PengajuanAudiensi::create([
            'userid' => $request->userid,
            'tanggal_pertemuan' => $request->tanggal_pertemuan,
            'waktu_pertemuan_start' => $request->waktu_pertemuan_start,
            'waktu_pertemuan_end' => $request->waktu_pertemuan_end,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'tempat_pertemuan' => '-',
        ]);

        return redirect()->route('pengusul.index')->with('success', 'Pengajuan berhasil dikirim.');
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
