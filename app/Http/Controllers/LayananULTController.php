<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();

        $limit = $request->get('limit', 5);
        $search = $request->get('query');

        if (auth()->user()->roles->id === 1  || auth()->user()->roles->id === 5) {
            $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja','tanda_terima']);
        } else {
            $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja','tanda_terima'])
                ->where('userid', auth()->user()->id);
        }
        
        if ($request->filled('klasifikasi')) {
            $layananULT->where('klasifikasilayananid', $request->klasifikasi);
        }

        if ($search) {
            $layananULT->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('perihal', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_layanan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_pengaduan', 'like', '%' . $search . '%');
            });
        }

        // Jika diminta export
        if ($request->boolean('export')) {
            $filters = $request->only(['klasifikasi','query']);
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\LayananULTExport(auth()->user(), $filters),
                'layanan-ult_' . date('Y-m-d-His') . '.xlsx'
            );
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
            'nama_instansi' => 'required|max:100',
            'perihal' => 'required',
            'deskripsi_layanan' => 'required_if:klasifikasilayananid,>1',
            'deskripsi_pengaduan' => 'required_if:klasifikasilayananid,1',
            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA|in:Lengkap,Tidak Lengkap',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'signature' => 'required'
        ], [
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama pelapor harus diisi.',
            'nama.max' => 'Nama pelapor tidak boleh lebih dari 100 karakter.',
            'nama_instansi.required' => 'Asal / Nama PT / Nama Instansi layanan harus diisi.',
            'nama_instansi.max' => 'Asal / Nama PT / Nama Instansi layanan tidak boleh lebih dari 100 karakter.',
            'perihal.required' => 'Perihal layanan harus diisi.',
            'deskripsi_layanan.required_if' => 'Deskripsi layanan harus diisi.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi.',
            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'signature.required' => 'Tanda tangan harus diisi.'
        ]);

        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'nama_instansi' => $request->nama_instansi,
            'perihal' => $request->perihal,
            'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
            'deskripsi_layanan' => $request->deskripsi_layanan ?? null,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan ?? null,
            'dokumen' => $request->has('dokumen') ? 'YA' : 'TIDAK',
            'signature' => $request->signature
        ]);
        
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'created',
            'description' => 'telah ditambahkan oleh ' . auth()->user()->name . '.'
        ]);

        if ($request->has('dokumen') && $request->dokumen === 'YA') {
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
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal' => 'required|date',
            'nama' => 'required|max:100',
            'nama_instansi' => 'required|max:100',
            'perihal' => 'required',
            'deskripsi_layanan' => 'required_if:klasifikasilayananid,>1',
            'deskripsi_pengaduan' => 'required_if:klasifikasilayananid,1',
            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA|integer|min:1',
            'kelengkapan' => 'required_if:dokumen,YA|in:Lengkap,Tidak Lengkap',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap'
        ], [
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama pelapor harus diisi.',
            'nama.max' => 'Nama pelapor tidak boleh lebih dari 100 karakter.',
            'nama_instansi.required' => 'Asal / Nama PT / Nama Instansi layanan harus diisi.',
            'nama_instansi.max' => 'Asal / Nama PT / Nama Instansi layanan tidak boleh lebih dari 100 karakter.',
            'perihal.required' => 'Perihal layanan harus diisi.',
            'deskripsi_layanan.required_if' => 'Deskripsi layanan harus diisi.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi.',
            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'jumlah_berkas.integer' => 'Jumlah berkas harus berupa angka.',
            'jumlah_berkas.min' => 'Jumlah berkas minimal 1.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kelengkapan.in' => 'Pilihan kelengkapan berkas tidak valid.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.'
        ]);

        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);

        $layananULT->update([
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'nama_instansi' => $request->nama_instansi,
            'perihal' => $request->perihal,
            'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
            'deskripsi_layanan' => $request->klasifikasilayananid == 1 ? null : ($request->deskripsi_layanan ?? null),
            'deskripsi_pengaduan' => $request->klasifikasilayananid == 1 ? ($request->deskripsi_pengaduan ?? null) : null,
            'dokumen' => $request->has('dokumen') ? 'YA' : 'TIDAK',
            // signature optional on update
            'signature' => $request->signature ? $request->signature : $layananULT->signature,
        ]);

        if ($request->has('dokumen') && $request->dokumen === 'YA') {
            if ($layananULT->tanda_terima) {
                $layananULT->tanda_terima->update([
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan
                ]);
            } else {
                \App\Models\TandaTerima::create([
                    'layananultid' => $layananULT->id,
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan
                ]);
            }
        }

        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'telah diperbarui oleh ' . auth()->user()->name . '.'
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
}
