<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewNotification; // Import event baru

class PengusulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $pengajuan = \App\Models\PengajuanAudiensi::where('userid', auth()->id())
            ->where('status', '!=', 'draft')
            ->orderBy('created_at', 'desc')->first();
        return view('pengusul.index', compact('pengajuan'));
    }

    public function draft() {
        $query = \App\Models\PengajuanAudiensi::where('userid', auth()->id())
            ->where('status', 'draft'); // Hanya tampilkan status draft

        if ($search = request('query')) {
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $limit = request('limit', 5);
        $pengajuan = $query->orderBy('created_at', 'desc')->paginate($limit);

        return view('pengusul.draft.index', compact('pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function history()
    {
        $query = \App\Models\PengajuanAudiensi::where('userid', auth()->id())
            ->where('status', '!=', 'draft'); // Hanya tampilkan selain status draft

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
        $pengajuan = $query->orderBy('created_at', 'desc')->paginate($limit);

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
            'tanggal' => 'required|date',
            'perihal' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pelaksanaan' => 'required|string|in:daring,luring',
            'tempat_pertemuan' => $request->input('pelaksanaan') === 'daring' ? 'required|max:100' : 'nullable',
        ], [
            'tanggal.required' => 'Tanggal masih kosong.',
            'perihal.required' => 'Perihal masih kosong.',
            'deskripsi.required' => 'Deskripsi masih kosong.',
            'pelaksanaan.required' => 'Pelaksanaan harus dipilih.',
            'tempat_pertemuan.required' => 'Tempat pertemuan masih kosong.',
            'tempat_pertemuan.max' => 'Tempat pertemuan maksimal 100 karakter.'
        ]);

        $pengajuan = \App\Models\PengajuanAudiensi::create([
            'userid' => auth()->id(),
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'pelaksanaan' => $request->pelaksanaan,
            'tempat_pertemuan' => $request->tempat_pertemuan ?? '-',
        ]);

        return redirect()->route('pengusul.pengajuan.draft')->with('success', 'Pengajuan berhasil dibuat.');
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
        $pengajuan = \App\Models\PengajuanAudiensi::where('id', $id)
            ->where('userid', auth()->id())
            ->where('status', 'draft')
            ->first();

        if (!$pengajuan) {
            return back()->with('error', 'Pengajuan tidak valid atau sudah diajukan.');
        }

        return view('pengusul.draft.edit', compact('pengajuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'perihal' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pelaksanaan' => 'required|string|in:daring,luring',
            'tempat_pertemuan' => $request->input('pelaksanaan') === 'daring' ? 'required|max:100' : 'nullable',
        ], [
            'tanggal.required' => 'Tanggal masih kosong.',
            'perihal.required' => 'Perihal masih kosong.',
            'deskripsi.required' => 'Deskripsi masih kosong.',
            'pelaksanaan.required' => 'Pelaksanaan harus dipilih.',
            'tempat_pertemuan.required' => 'Tempat pertemuan masih kosong.',
            'tempat_pertemuan.max' => 'Tempat pertemuan maksimal 100 karakter.'
        ]);

        $pengajuan = \App\Models\PengajuanAudiensi::where('id', $id)
            ->where('userid', auth()->id())
            ->firstOrFail();

        $pengajuan->update([
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'pelaksanaan' => $request->pelaksanaan,
            'tempat_pertemuan' => $request->tempat_pertemuan ?? '-',
        ]);

        return redirect()->route('pengusul.pengajuan.draft')->with('success', 'Pengajuan berhasil diubah.');
    }

    public function ajukan($id) {
        $data = \App\Models\PengajuanAudiensi::where('id', $id)
            ->where('userid', auth()->id())
            ->where('status', 'draft')
            ->first();

        if (!$data) {
            return back()->with('error', 'Pengajuan tidak valid atau sudah diajukan.');
        }

        try {
            $pengajuan = \App\Models\PengajuanAudiensi::findOrFail($id);
            $pengajuan->status = 'pending';
            $pengajuan->save();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengajukan: ' . $e->getMessage());
        }

        $sekretaris = \App\Models\User::where('roleid', 2)->first();
        if ($sekretaris) {
            NewNotification::dispatch(
            $sekretaris->id, // Sekretaris ID dinamis
            '/pengajuan/' . $data->id . '/show', // Example route
            'Pengajuan Audiensi Baru',
            'Pengajuan perihal "' . $data->perihal . '".'
            );
        }

        return redirect()->route('pengusul.index')->with('success', 'Pengajuan berhasil diajukan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\PengajuanAudiensi::findOrFail($id)->delete();
        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }
}
