<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // jumlah data yang ditampilkan per paginasi halaman
        $pagination = 10;
        $role = Role::all();

        if ($request->search) {
            $user = User::with('roles')
                ->select('id', 'nama_user', 'username', 'role', 'foto')
                ->whereAny(['nama_user', 'username'], 'LIKE', '%' . $request->search . '%')
                ->paginate($pagination)
                ->withQueryString();
        } else {
            $user = User::with('roles')
                ->select('id', 'nama_user', 'username', 'role', 'foto')
                ->orderBy('nama_user', 'asc')
                ->paginate($pagination);
        }

        // tampilkan data ke view
        return view('user.index', compact('user', 'role'))->with('i', ($request->input('page', 1) - 1) * $pagination);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $role = Role::all();
        // tampilkan form tambah data
        return view('user.create', compact('role'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Catat data yang diterima
        Log::info('Data yang diterima:', $request->all());

        // Validasi form
        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required|unique:users',
            'password' => [
                'required',
                'string',
                'min:3',
            ],
            'role'      => 'required|exists:role,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_user.required' => 'Nama user tidak boleh kosong.',
            'username.required'  => 'Username tidak boleh kosong.',
            'username.unique'    => 'Username sudah ada.',
            'password.required'  => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 3 karakter.',
            'role.required'      => 'Role tidak boleh kosong.',
            'role.exists'        => 'Role yang dipilih tidak valid.'
        ]);

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $storedPath = $request->file('foto')->store('foto_user', 'public');
            $fotoPath = basename($storedPath); // Hanya nama file tanpa folder prefix
        }

        // Simpan data user
        $user = User::create([
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'password'  => bcrypt($request->password),
            'role'      => $request->role,
            'foto' => $fotoPath,
        ]);

        // Log informasi data yang berhasil disimpan
        Log::info('Data user berhasil dibuat:', ['id' => $user->id]);

        // Redirect ke halaman index setelah berhasil simpan
        return redirect()->route('user.index')->with('success', 'Data user berhasil disimpan.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        // dapatkan data berdasarakan "id"
        $user = User::findOrFail($id);

        $role = Role::all();
        // tampilkan form ubah data
        return view('user.edit', compact('user', 'role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // validasi form
        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required|unique:users,username,' . $id,
            'role'      => 'required|exists:role,id',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // max 2MB
        ], [
            'nama_user.required' => 'Nama user tidak boleh kosong.',
            'username.required'  => 'Username tidak boleh kosong.',
            'username.unique'    => 'Username sudah ada.',
            'role.required'      => 'Role tidak boleh kosong.',
            'role.in'            => 'Role yang dipilih tidak valid.',
        ]);

        // ambil data user
        $user = User::findOrFail($id);

        // simpan data input ke array update
        $dataUpdate = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'role'      => $request->role,
        ];

        // jika password diisi
        if ($request->filled('password')) {
            $request->validate([
                'password' => [
                    'required',
                    'string',
                    'min:3',
                ],
            ], [
                'password.required' => 'Password tidak boleh kosong.',
                'password.min'      => 'Password minimal 3 karakter.',
            ]);

            $dataUpdate['password'] = bcrypt($request->password);
        }

        // jika ada file foto baru
        if ($request->hasFile('foto')) {
            // hapus foto lama jika ada
            if ($user->foto && \Illuminate\Support\Facades\Storage::exists('public/foto_user/' . $user->foto)) {
                \Illuminate\Support\Facades\Storage::delete('public/foto_user/' . $user->foto);
            }

            // simpan foto baru ke folder 'foto_user'
            $fotoPath = $request->file('foto')->store('foto_user', 'public');
            // Extract hanya nama file tanpa folder prefix
            $dataUpdate['foto'] = basename($fotoPath);
        }
        // Jika admin ingin hapus foto user (tanpa upload foto baru)
        elseif ($request->has('hapus_foto') && $request->hapus_foto == '1') {
            // hapus foto lama jika ada
            if ($user->foto && \Illuminate\Support\Facades\Storage::exists('public/foto_user/' . $user->foto)) {
                \Illuminate\Support\Facades\Storage::delete('public/foto_user/' . $user->foto);
            }
            // Set foto menjadi null
            $dataUpdate['foto'] = null;
        }

        // update data ke database
        $user->update($dataUpdate);

        // Jika user sedang update profil mereka sendiri dan ada foto baru
        if (Auth::id() == $user->id && $request->hasFile('foto')) {
            // Set flag untuk refresh avatar
            $request->session()->put('auth.photo_updated', true);
        }

        // redirect ke halaman index
        return redirect()->route('user.index')->with('success', 'Data user berhasil diubah.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dapatkan data berdasarakan "id"
        $user = User::findOrFail($id);

        // hapus data
        $user->delete();

        // redirect ke halaman index dan tampilkan pesan berhasil hapus data
        return redirect()->route('user.index')->with('success', 'Data user berhasil dihapus.');
    }
}
