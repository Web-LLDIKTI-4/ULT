<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('profile.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email',
            'username' => 'required',
            'phone' => 'required|max:15',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'username.required' => 'Username tidak boleh kosong.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Gambar harus berformat jpeg, png, jpg, gif, atau svg.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Cek email sudah dipakai user lain
        $user = auth()->user();

        foreach (['email', 'username', 'phone'] as $field) {
            if (\App\Models\User::where($field, $request->$field)->where('id', '!=', $user->id)->exists()) {
                return back()->withErrors([$field => ucfirst($field).' sudah terdaftar pada akun lain.'])->withInput();
            }
        }

        // Simpan data original untuk tracking perubahan
        $changes = [];
        $originalData = [
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'phone' => $user->phone,
            'foto' => $user->foto,
        ];

        // Update data dan catat perubahan
        if ($user->name !== $request->name) {
            $changes[] = "Mengubah Nama dari '{$user->name}' menjadi '{$request->name}'";
            $user->name = $request->name;
        }

        if ($user->email !== $request->email) {
            $changes[] = "Mengubah Email dari '{$user->email}' menjadi '{$request->email}'";
            $user->email = $request->email;
        }

        if ($user->username !== $request->username) {
            $changes[] = "Mengubah Username dari '{$user->username}' menjadi '{$request->username}'";
            $user->username = $request->username;
        }

        if ($user->phone !== $request->phone) {
            $changes[] = "Mengubah No. Telepon dari '{$user->phone}' menjadi '{$request->phone}'";
            $user->phone = $request->phone;
        }

        // Upload dan hapus foto lama jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if (! empty($user->foto) && Storage::disk('public')->exists('foto_profiles/'.$user->foto)) {
                Storage::disk('public')->delete('foto_profiles/'.$user->foto);
            }

            // Upload foto baru ke storage
            $foto = $request->file('foto');
            $fileName = time().'_'.$foto->getClientOriginalName();
            $foto->storeAs('foto_profiles', $fileName, 'public');
            $user->foto = $fileName; // Simpan hanya nama file
            
            $changes[] = $originalData['foto'] 
                ? "Mengganti foto profil dari '{$originalData['foto']}' menjadi '{$fileName}'"
                : "Mengunggah foto profil baru: '{$fileName}'";
        }

        $user->save();

        // Catat log hanya jika ada perubahan
        if (!empty($changes)) {
            $keterangan = "Memperbarui profil pengguna:\n" . implode("\n", $changes);
            
            \App\Models\LogPengguna::create([
                'userid' => \Illuminate\Support\Facades\Auth::id(),
                'aktivitas' => 'Memperbarui Profil',
                'ip_address' => $request->ip(),
                'lokasi' => get_location_from_ip($request->ip()),
                'user_agent' => $request->userAgent(),
                'keterangan' => $keterangan,
            ]);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
