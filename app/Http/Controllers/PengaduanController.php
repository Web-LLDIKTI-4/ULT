<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();
        $status_layanan = \App\Models\StatusLayanan::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();

        $search = request('query');
        $limit = request('limit', 10); // default limit lebih masuk akal
        $statusFilter = request('status');
        $klasifikasiFilter = request('klasifikasi');

        if (auth()->user()->roles->id === 1) {
            $query = \App\Models\Layanan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_layanan',
                'tim_kerja'
            ]);
        } else {
            $query = \App\Models\Layanan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_layanan',
                'tim_kerja'
            ])->where('userid', $user->id);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%");
            });
        }

        if (!empty($statusFilter)) {
            $query->where('statuslayananid', $statusFilter);
        }

        if (!empty($klasifikasiFilter)) {
            $query->where('klasifikasilayananid', $klasifikasiFilter);
        }

        $pengaduan = $query->orderByDesc('created_at')->paginate($limit);

        return view('pengaduan.index', compact('setting', 'status_layanan', 'klasifikasi_layanan', 'pengaduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $setting = \App\Models\Settings::first();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_layanan = \App\Models\StatusLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();
        
        return view('pengaduan.create', compact('setting', 'kategori_pelapor', 'klasifikasi_layanan', 'status_layanan', 'tim_kerja'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'tanggal_masuk' => 'required|date',
            'nama_pelapor' => 'required|max:100',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuslayananid' => 'required|exists:status_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'deskripsi_pengaduan' => 'required|max:1000'
        ];

        $messages = [
            'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
            'tanggal_masuk.date' => 'Tanggal masuk tidak valid.',
            'nama_pelapor.required' => 'Nama pelapor harus diisi.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'kategoripelaporid.exists' => 'Kategori pelapor tidak valid.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasilayananid.exists' => 'Klasifikasi layanan tidak valid.',
            'statuslayananid.required' => 'Status layanan harus dipilih.',
            'statuslayananid.exists' => 'Status layanan tidak valid.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'timkerjaid.exists' => 'Tim kerja tidak valid.',
            'deskripsi_pengaduan.required' => 'Deskripsi pengaduan harus diisi.',
            'deskripsi_pengaduan.max' => 'Deskripsi pengaduan maksimal 1000 karakter.',
        ];

        // Misal id status tindak lanjut adalah 2, sesuaikan dengan id di database Anda
        $idTindakLanjut = 2;
        if ($request->input('statuslayananid') == $idTindakLanjut) {
            $rules['bukti_tindak_lanjut'] = 'required|max:1000';
            $rules['tanggal_tindak_lanjut'] = 'required|date';
            $messages['bukti_tindak_lanjut.required'] = 'Deskripsi tindak lanjut harus diisi.';
            $messages['bukti_tindak_lanjut.max'] = 'Deskripsi tindak lanjut maksimal 1000 karakter.';
            $messages['tanggal_tindak_lanjut.required'] = 'Tanggal tindak lanjut harus diisi.';
            $messages['tanggal_tindak_lanjut.date'] = 'Tanggal tindak lanjut tidak valid.';
        }

        $request->validate($rules, $messages);

        \App\Models\Layanan::create([
            'userid' => auth()->id(),
            'tanggal_masuk' => $request->tanggal_masuk,
            'nama_pelapor' => $request->nama_pelapor,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'statuslayananid' => $request->statuslayananid,
            'timkerjaid' => $request->timkerjaid,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'bukti_tindak_lanjut' => $request->input('bukti_tindak_lanjut', null),
            'tanggal_tindak_lanjut' => $request->input('tanggal_tindak_lanjut', null),
        ]);

        return back()->with('success', 'Pengaduan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $setting = \App\Models\Settings::first();
        $pengaduan = \App\Models\Layanan::with([
            'user',
            'kategori_pelapor',
            'klasifikasi_layanan',
            'status_layanan',
            'tim_kerja'
        ])->findOrFail($id);

        return view('pengaduan.detail', compact('setting', 'pengaduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $setting = \App\Models\Settings::first();
        $pengaduan = \App\Models\Layanan::findOrFail($id);
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_layanan = \App\Models\StatusLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();

        return view('pengaduan.edit', compact('setting', 'pengaduan', 'kategori_pelapor', 'klasifikasi_layanan', 'status_layanan', 'tim_kerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'tanggal_masuk' => 'required|date',
            'nama_pelapor' => 'required|max:100',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuslayananid' => 'required|exists:status_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'deskripsi_pengaduan' => 'required|max:1000'
        ];

        $messages = [
            // Pesan validasi yang sama seperti pada metode store
        ];

        // Misal id status tindak lanjut adalah 2, sesuaikan dengan id di database Anda
        $idTindakLanjut = 2;
        if ($request->input('statuslayananid') == $idTindakLanjut) {
            $rules['deskripsi_tindaklanjut'] = 'required|max:1000';
            $rules['tanggal_tindak_lanjut'] = 'required|date';
            $messages['deskripsi_tindaklanjut.required'] = 'Deskripsi tindak lanjut harus diisi.';
            $messages['deskripsi_tindaklanjut.max'] = 'Deskripsi tindak lanjut maksimal 1000 karakter.';
            $messages['tanggal_tindak_lanjut.required'] = 'Tanggal tindak lanjut harus diisi.';
            $messages['tanggal_tindak_lanjut.date'] = 'Tanggal tindak lanjut tidak valid.';
        }

        $request->validate($rules, $messages);

        $pengaduan = \App\Models\Layanan::findOrFail($id);
        $pengaduan->update([
            'tanggal_masuk' => $request->tanggal_masuk,
            'nama_pelapor' => $request->nama_pelapor,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'statuslayananid' => $request->statuslayananid,
            'timkerjaid' => $request->timkerjaid,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'bukti_tindak_lanjut' => $request->input('deskripsi_tindaklanjut', null),
            'tanggal_tindak_lanjut' => $request->input('tanggal_tindak_lanjut', null),
        ]);

        return back()->with('success', 'Pengaduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $layanan = \App\Models\Layanan::findOrFail($id);
        $layanan->delete();

        return back()->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function import (Request $request) {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa file Excel atau CSV.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        // Proses import file
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\PengaduanImport, $request->file('file'));

        return back()->with('success', 'File berhasil diimpor.');
    }

    public function export () {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PengaduanExport, 'pengaduan.xlsx');
    }
}
