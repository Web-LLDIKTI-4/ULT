<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();

        $limit = request('limit', 5);
        $search = request('query');

        if (auth()->user()->roles->id === 1  || auth()->user()->roles->id === 5) {
            $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja']);
        } else {
            $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja'])
                ->where('userid', auth()->user()->id);
        }
        
        if (request('klasifikasi')) {
            $layananULT->where('klasifikasilayananid', request('klasifikasi'));
        }

        if ($search) {
            $layananULT->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('perihal', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $layananULT = $layananULT->orderByDesc('created_at')->paginate($limit)->withQueryString();

        return view('layanan-ult.index', compact('layananULT', 'klasifikasi_layanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();

        return view('layanan-ult.create', compact('klasifikasi_layanan', 'tim_kerja'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal' => 'required|date',
            'nama' => 'required|max:100',
            'asal' => 'required|max:100',
            'perihal' => 'required|max:255',
            'deskripsi' => 'required'
        ], [
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama pelapor harus diisi.',
            'nama.max' => 'Nama pelapor tidak boleh lebih dari 100 karakter.',
            'asal.required' => 'Asal layanan harus diisi.',
            'asal.max' => 'Asal layanan tidak boleh lebih dari 100 karakter.',
            'perihal.required' => 'Perihal layanan harus diisi.',
            'deskripsi.required' => 'Deskripsi layanan harus diisi.'
        ]);

        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'asal' => $request->asal,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
            'dokumen' => $request->has('dokumen') ? 'YA' : 'TIDAK'
        ]);
        
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'created',
            'description' => 'telah ditambahkan oleh ' . auth()->user()->name . '.'
        ]);

        if ($request->has('dokumen') && $request->dokumen === 'YA') {
            $request->validate([
                'nama_berkas' => 'required|max:100',
                'jumlah_berkas' => 'required|integer|min:1',
                'kelengkapan' => 'required|in:Lengkap,Tidak Lengkap'
            ], [
                'nama_berkas.required' => 'Nama berkas harus diisi.',
                'nama_berkas.max' => 'Nama berkas tidak boleh lebih dari 100 karakter.',
                'jumlah_berkas.required' => 'Jumlah berkas harus diisi.',
                'jumlah_berkas.integer' => 'Jumlah berkas harus berupa angka.',
                'jumlah_berkas.min' => 'Jumlah berkas minimal 1.',
                'kelengkapan.required' => 'Kelengkapan berkas harus dipilih.',
                'kelengkapan.in' => 'Pilihan kelengkapan berkas tidak valid.'
            ]);

            \App\Models\TandaTerima::create([
                'layananultid' => $layananULT->id,
                'nama_berkas' => $request->nama_berkas,
                'jumlah_berkas' => $request->jumlah_berkas,
                'kelengkapan' => $request->kelengkapan,
                'kekurangan' => $request->kekurangan
            ]);
        }

        return back()->with('success', 'Layanan ULT berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja', 'tanda_terima'])->findOrFail($id);
        $logs = \App\Models\LogLayananULT::where('layananultid', $layananULT->id)
            ->orderByDesc('created_at')
            ->get();
        return view('layanan-ult.detail', compact('layananULT', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();
        return view('layanan-ult.edit', compact('layananULT', 'klasifikasi_layanan', 'tim_kerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|max:100',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'perihal' => 'required|max:255',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'deskripsi' => 'required'
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama layanan harus diisi.',
            'nama.max' => 'Nama layanan tidak boleh lebih dari 100 karakter.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'perihal.required' => 'Perihal layanan harus diisi.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'deskripsi.required' => 'Deskripsi layanan harus diisi.'
        ]);

        $layananULT = \App\Models\LayananULT::findOrFail($id);
        $layananULT->update([
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'perihal' => $request->perihal,
            'deskripsi' => $request->deskripsi,
            'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
            'dokumen' => $request->has('dokumen') ? 'YA' : 'TIDAK'
        ]);

        if ($request->has('dokumen') && $request->dokumen === 'YA') {
            $request->validate([
                'nama_berkas' => 'required|max:100',
                'jumlah_berkas' => 'required|integer|min:1',
                'kelengkapan' => 'required|in:Lengkap,Tidak Lengkap'
            ], [
                'nama_berkas.required' => 'Nama berkas harus diisi.',
                'nama_berkas.max' => 'Nama berkas tidak boleh lebih dari 100 karakter.',
                'jumlah_berkas.required' => 'Jumlah berkas harus diisi.',
                'jumlah_berkas.integer' => 'Jumlah berkas harus berupa angka.',
                'jumlah_berkas.min' => 'Jumlah berkas minimal 1.',
                'kelengkapan.required' => 'Kelengkapan berkas harus dipilih.',
                'kelengkapan.in' => 'Pilihan kelengkapan berkas tidak valid.'
            ]);

            \App\Models\TandaTerima::where('layananultid', $id)
                ->update([
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan
                ]);
        }

        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => "telah diperbarui oleh " . auth()->user()->name . "."
        ]);

        return back()->with('success', 'Layanan ULT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $layananULT = \App\Models\LayananULT::findOrFail($id);
        $layananULT->delete();

        return back()->with('success', 'Layanan ULT berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls'
        ], [
            'file.required' => 'File harus diunggah.',
            'file.file' => 'File tidak valid.',
            'file.mimes' => 'Hanya file dengan format xlsx, csv, atau xls yang diperbolehkan.'
        ]);

        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\LayananULTImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LayananULTExport, 'layanan-ult.xlsx');
    }
}
