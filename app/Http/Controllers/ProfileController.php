<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = \App\Models\Settings::first();
        return view('dashboard.profile.index', compact('setting'));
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
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Gambar harus berformat jpeg, png, jpg, gif, atau svg.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.'
        ]);

        // Cek email sudah dipakai user lain
        $user = auth()->user();
        $emailExists = \App\Models\User::where('email', $request->email)->where('id', '!=', $user->id)->exists();
        if ($emailExists) {
            return back()->withErrors(['email' => 'Email sudah terdaftar pada akun lain.'])->withInput();
        }

        $user->name = $request->name;
        $user->email = $request->email;

        // Hapus foto lama jika ada dan upload foto baru
        if ($request->hasFile('foto')) {
            if (!empty($user->foto) && file_exists(public_path('foto_profiles/' . $user->foto))) {
                @unlink(public_path('foto_profiles/' . $user->foto));
            }
            $foto = $request->file('foto');
            $fotoName = 'foto_profile_' . time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('foto_profiles'), $fotoName);
            $user->foto = $fotoName;
        }

        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
