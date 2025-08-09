<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function index(): View
    {
        // dapatkan data berdasarakan "id"
        $profil = Profil::findOrFail(1);

        // tampilkan data ke view
        return view('profil.index', compact('profil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(): View
    {
        // dapatkan data berdasarakan "id"
        $profil = Profil::findOrFail(1);

        // tampilkan form ubah data
        return view('profil.edit', compact('profil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): RedirectResponse
{
    // Debug: Log request data
    Log::info('ProfilController update called', [
        'has_logo_instansi' => $request->hasFile('logo_instansi'),
        'request_data' => $request->except('_token', '_method')
    ]);

    // validasi form
    $request->validate([
        'nama_aplikasi'          => 'required',
        'kepanjangan_aplikasi'   => 'required',
        'nama_copyright'         => 'required',
        'logo_instansi'          => 'nullable|image|mimes:jpeg,jpg,png|max:1024'
    ], [
        'nama_aplikasi.required'        => 'Nama Aplikasi tidak boleh kosong.',
        'kepanjangan_aplikasi.required' => 'Kepanjangan Nama Aplikasi tidak boleh kosong.',
        'nama_copyright.required'       => 'Nama Copyright tidak boleh kosong.',
        'logo_instansi.image'           => 'Logo harus berupa file gambar dengan jenis: jpeg, jpg, png.',
        'logo_instansi.mimes'           => 'Logo harus berupa file dengan jenis: jpeg, jpg, png.',
        'logo_instansi.max'             => 'Logo tidak boleh lebih besar dari 1 MB.'
    ]);

    // dapatkan data berdasarkan ID
    $profil = Profil::findOrFail(1);

    $data = [
        'nama_aplikasi'        => $request->nama_aplikasi,
        'kepanjangan_aplikasi' => $request->kepanjangan_aplikasi,
        'nama_copyright'       => $request->nama_copyright,
    ];

    // Handle hapus logo instansi
    if ($request->has('hapus_logo_instansi') && $request->hapus_logo_instansi) {
        Log::info('Processing logo instansi deletion');
        
        // hapus file logo lama jika ada
        if ($profil->logo_instansi && Storage::exists('public/logo/' . $profil->logo_instansi)) {
            Storage::delete('public/logo/' . $profil->logo_instansi);
            Log::info('Logo instansi deleted: ' . $profil->logo_instansi);
        }
        
        // set logo instansi jadi null
        $data['logo_instansi'] = null;
    }
    // jika ada file logo_instansi baru
    elseif ($request->hasFile('logo_instansi')) {
        Log::info('Processing logo_instansi upload');
        $logoInstansi = $request->file('logo_instansi');
        
        // Buat nama file unik
        $filename = 'instansi_' . time() . '.' . $logoInstansi->getClientOriginalExtension();
        
        // Store file
        $logoInstansi->storeAs('public/logo', $filename);
        Log::info('Logo instansi stored as: ' . $filename);

        // hapus logo lama jika ada
        if ($profil->logo_instansi && Storage::exists('public/logo/' . $profil->logo_instansi)) {
            Storage::delete('public/logo/' . $profil->logo_instansi);
            Log::info('Old logo instansi deleted: ' . $profil->logo_instansi);
        }

        // simpan nama file baru
        $data['logo_instansi'] = $filename;
    }

    // update data
    $profil->update($data);

    // redirect ke halaman index dan tampilkan pesan berhasil
    return redirect()->route('profil.index')->with('success', 'Profil instansi berhasil diubah.');
}
}