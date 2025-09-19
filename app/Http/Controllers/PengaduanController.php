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
        $userid = auth()->user()->id;
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::all();
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();

        $search = request('query');
        $limit = request('limit', 5);

        if (auth()->user()->roles->id === 1 || auth()->user()->roles->id === 5) {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'tim_kerja'
            ]);
        } else {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'tim_kerja'
            ])->where('userid', $userid);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (!empty(request('statustindaklanjutid'))) {
            $query->where('statustindaklanjutid', request('statustindaklanjutid'));
        }

        if (!empty(request('platformid'))) {
            $query->where('platformid', request('platformid'));
        }

        if (!empty(request('klasifikasilayananid'))) {
            $query->where('klasifikasilayananid', request('klasifikasilayananid'));
        }

        if (!empty(request('statuspengaduanid'))) {
            $query->where('statuspengaduanid', request('statuspengaduanid'));
        }

        $pengaduan = $query->orderByDesc('created_at')->paginate($limit);

        return view('pengaduan.index', compact('platform_pengaduan', 'klasifikasi_layanan', 'status_tindaklanjut', 'status_pengaduan', 'pengaduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_layanan = \App\Models\StatusLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();

        return view('pengaduan.create', compact('platform_pengaduan', 'kategori_pelapor', 'klasifikasi_layanan', 'status_layanan', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'platformid' => 'required|exists:platform_pengaduan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuslayananid' => 'required|exists:status_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'bukti_tindaklanjut' => $request->statuslayananid === '1' ? 'required' : 'nullable',
            'tanggal_tindaklanjut' => $request->statuslayananid === '1' ? 'required|date' : 'nullable|date',
            'statuspengaduanid' => 'required|exists:status_pengaduan,id',
        ], [
            'platformid.required' => 'Platform harus dipilih.',
            'platformid.exists' => 'Platform tidak valid.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'kategoripelaporid.exists' => 'Kategori pelapor tidak valid.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasilayananid.exists' => 'Klasifikasi layanan tidak valid.',
            'statuslayananid.required' => 'Status layanan harus dipilih.',
            'statuslayananid.exists' => 'Status layanan tidak valid.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'timkerjaid.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal masuk harus diisi.',
            'tanggal.date' => 'Tanggal masuk tidak valid.',
            'deskripsi.required' => 'Deskripsi layanan harus diisi.',
            'bukti_tindaklanjut.required' => 'Bukti tindaklanjut harus diisi.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindaklanjut harus diisi.',
            'tanggal_tindaklanjut.date' => 'Tanggal tindaklanjut tidak valid.',
            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'statuspengaduanid.exists' => 'Status pengaduan tidak valid.',
        ]);

        if ($request->platformid === '1') { // Instagram
            $request->validate([
                'identitas_pelapor_instagram' => 'required|max:100',
            ], [
                'identitas_pelapor_instagram.required' => 'Username pelapor harus diisi.',
                'identitas_pelapor_instagram.max' => 'Username pelapor maksimal 100 karakter.',
            ]);

           $pengaduan = \App\Models\Pengaduan::create([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_instagram,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' =>$pengaduan->id,
                'activity' => 'created',
                'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil dibuat.');
        } elseif ($request->platformid === '2') {
            $request->validate([
                'identitas_pelapor_whatsapp' => 'required|max:100|numeric'
            ], [
                'identitas_pelapor_whatsapp.required' => 'Nomor whatsapp pelapor harus diisi.',
                'identitas_pelapor_whatsapp.max' => 'Nomor whatsapp pelapor maksimal 100 karakter.',
                'identitas_pelapor_whatsapp.numeric' => 'Nomor whatsapp pelapor harus berupa angka.'
            ]);

           $pengaduan = \App\Models\Pengaduan::create([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_whatsapp,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' =>$pengaduan->id,
                'activity' => 'created',
                'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil dibuat.');
        } elseif ($request->platformid === '3') {
            $request->validate([
                'identitas_pelapor_email' => 'required|max:100|email'
            ], [
                'identitas_pelapor_email.required' => 'Email pelapor harus diisi.',
                'identitas_pelapor_email.max' => 'Email pelapor maksimal 100 karakter.',
                'identitas_pelapor_email.email' => 'Format email pelapor tidak valid.'
            ]);

           $pengaduan = \App\Models\Pengaduan::create([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_email,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' =>$pengaduan->id,
                'activity' => 'created',
                'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil dibuat.');
        } elseif ($request->platformid === '4') {
            $request->validate([
                'identitas_pelapor_lapor' => 'required|max:100'
            ], [
                'identitas_pelapor_lapor.required' => 'Identitas pelapor harus diisi.',
                'identitas_pelapor_lapor.max' => 'Identitas pelapor maksimal 100 karakter.'
            ]);

           $pengaduan = \App\Models\Pengaduan::create([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_lapor,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' =>$pengaduan->id,
                'activity' => 'created',
                'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil dibuat.');
        } else {
            $request->validate([
                'nama' => 'required|max:100'
            ], [
                'nama.required' => 'Identitas pelapor harus diisi.',
                'nama.max' => 'Identitas pelapor maksimal 100 karakter.'
            ]);

           $pengaduan = \App\Models\Pengaduan::create([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduan' =>$pengaduan->id,
                'activity' => 'created',
                'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil dibuat.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::with([
            'user',
            'kategori_pelapor',
            'klasifikasi_layanan',
            'status_layanan',
            'tim_kerja'
        ])->findOrFail($id);
        $logs = \App\Models\LogLayanan::where('pengaduanid', $id)->orderByDesc('created_at')->get();

        return view('pengaduan.detail', compact('pengaduan', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $layanan = \App\Models\Pengaduan::findOrFail($id);
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_layanan = \App\Models\StatusLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();

        return view('pengaduan.edit', compact('layanan', 'platform_pengaduan', 'kategori_pelapor', 'klasifikasi_layanan', 'status_layanan', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'platformid' => 'required|exists:platform_pengaduan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuslayananid' => 'required|exists:status_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'bukti_tindaklanjut' => $request->statuslayananid === '1' ? 'required' : 'nullable',
            'tanggal_tindaklanjut' => $request->statuslayananid === '1' ? 'required|date' : 'nullable|date',
            'statuspengaduanid' => 'required|exists:status_pengaduan,id',
        ], [
            'platformid.required' => 'Platform harus dipilih.',
            'platformid.exists' => 'Platform tidak valid.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'kategoripelaporid.exists' => 'Kategori pelapor tidak valid.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasilayananid.exists' => 'Klasifikasi layanan tidak valid.',
            'statuslayananid.required' => 'Status layanan harus dipilih.',
            'statuslayananid.exists' => 'Status layanan tidak valid.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'timkerjaid.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal masuk harus diisi.',
            'tanggal.date' => 'Tanggal masuk tidak valid.',
            'deskripsi.required' => 'Deskripsi layanan harus diisi.',
            'bukti_tindaklanjut.required' => 'Bukti tindaklanjut harus diisi.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindaklanjut harus diisi.',
            'tanggal_tindaklanjut.date' => 'Tanggal tindaklanjut tidak valid.',
            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'statuspengaduanid.exists' => 'Status pengaduan tidak valid.',
        ]);

        if ($request->platformid === '1') { // Instagram
            $request->validate([
                'identitas_pelapor_instagram' => 'required|max:100',
            ], [
                'identitas_pelapor_instagram.required' => 'Username pelapor harus diisi.',
                'identitas_pelapor_instagram.max' => 'Username pelapor maksimal 100 karakter.',
            ]);

            $pengaduan = \App\Models\Pengaduan::findOrFail($id);
            $pengaduan->update([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_instagram,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' => $pengaduan->id,
                'activity' => 'updated',
                'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil diubah.');
        } elseif ($request->platformid === '2') { // WhatsApp
            $request->validate([
                'identitas_pelapor_whatsapp' => 'required|numeric'
            ], [
                'identitas_pelapor_whatsapp.required' => 'Nomor whatsapp pelapor harus diisi.',
                'identitas_pelapor_whatsapp.numeric' => 'Nomor whatsapp pelapor harus berupa angka.'
            ]);

            $pengaduan = \App\Models\Pengaduan::findOrFail($id);
            $pengaduan->update([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_whatsapp,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' => $pengaduan->id,
                'activity' => 'updated',
                'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil diubah.');
        } elseif ($request->platformid === '3') { // Email
            $request->validate([
                'identitas_pelapor_email' => 'required|max:100|email'
            ], [
                'identitas_pelapor_email.required' => 'Email pelapor harus diisi.',
                'identitas_pelapor_email.max' => 'Email pelapor maksimal 100 karakter.',
                'identitas_pelapor_email.email' => 'Format email pelapor tidak valid.'
            ]);

            $pengaduan = \App\Models\Pengaduan::findOrFail($id);
            $pengaduan->update([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_email,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' => $pengaduan->id,
                'activity' => 'updated',
                'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil diubah.');
        } elseif ($request->platformid === '4') { // Lapor
            $request->validate([
                'identitas_pelapor_lapor' => 'required|max:100'
            ], [
                'identitas_pelapor_lapor.required' => 'Identitas pelapor harus diisi.',
                'identitas_pelapor_lapor.max' => 'Identitas pelapor maksimal 100 karakter.'
            ]);

            $pengaduan = \App\Models\Pengaduan::findOrFail($id);
            $pengaduan->update([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->identitas_pelapor_lapor,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' => $pengaduan->id,
                'activity' => 'updated',
                'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil diubah.');
        } else {
            $request->validate([
                'nama' => 'required|max:100'
            ], [
                'nama.required' => 'Identitas pelapor harus diisi.',
                'nama.max' => 'Identitas pelapor maksimal 100 karakter.'
            ]);

            $pengaduan = \App\Models\Pengaduan::findOrFail($id);
            $pengaduan->update([
                'userid' => auth()->id(),
                'platformid' => $request->platformid,  
                'kategoripelaporid' => $request->kategoripelaporid,
                'klasifikasilayananid' => $request->klasifikasilayananid,
                'statuslayananid' => $request->statuslayananid,
                'timkerjaid' => $request->timkerjaid,
                'tanggal' => $request->tanggal,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'bukti_tindaklanjut' => $request->bukti_tindaklanjut,
                'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
                'statuspengaduanid' => $request->statuspengaduanid,
            ]);

            \App\Models\LogLayanan::create([
                'pengaduanid' => $pengaduan->id,
                'activity' => 'updated',
                'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
            ]);

            return back()->with('success', 'Pengaduan berhasil diubah.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::findOrFail($id);
        $pengaduan->delete();

        return back()->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function import(Request $request)
    {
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
