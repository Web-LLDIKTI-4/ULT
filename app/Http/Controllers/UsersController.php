<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('users.index');
    }

    public function getData()
    {
        $users = \App\Models\User::with('roles')
            ->orderBy('name');
        $pemilikData = \App\Models\User::idPemilikData();

        return datatables()->eloquent($users)
            ->addIndexColumn()
            ->addColumn('role', function ($row) {
                return $row->roles->jenis_role ?? '-';
            })
            ->addColumn('action', function ($row) use ($pemilikData) {
                return view('users.action', ['item' => $row, 'punyaData' => $pemilikData->contains($row->id)])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Display a listing of users with the 'PENGUSUL' role.
     */
    public function pengusul(Request $request)
    {
        $users = \App\Models\User::with('roles')
            ->where('roleid', 6) // Ambil hanya pengguna dengan roleid 6 (PENGUSUL)
            ->orderByDesc('created_at')
            ->get();

        return view('users.pengusul', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \App\Models\Role::orderBy('jenis_role')->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|min:3|unique:users,username|regex:/^\S+$/',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|max:15|unique:users,phone',
            'role' => $this->roleRules($request),
            'password' => 'required|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            'password_confirmation' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'username.required' => 'Username tidak boleh kosong.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.unique' => 'Username sudah terdaftar.',
            'username.regex' => 'Username tidak boleh mengandung spasi.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'phone.unique' => 'Nomor telepon sudah terdaftar.',
            'role.required' => 'Role harus dipilih.',
            'role.exists' => 'Role tidak valid.',
            'role.not_in' => 'Hanya Superadmin yang boleh memberikan role Superadmin.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex' => 'Password harus mengandung setidaknya satu huruf besar, satu angka, dan satu karakter khusus.',
            'password_confirmation.required' => 'Konfirmasi password tidak boleh kosong.',
        ]);

        // Proses pendaftaran pengguna
        $user = \App\Models\User::create([
            'roleid' => $request->role,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status_account' => null,
        ]);

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil menambahkan pengguna baru.',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil menambahkan pengguna baru: '.$user->name,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = \App\Models\User::with('roles')->findOrFail($id);

        if (! $user) {
            return redirect()->route('users.index')->with('error', 'User tidak ditemukan.');
        } elseif ($user->roles->id === 1) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat melihat detail Superadmin.');
        } else {
            return view('users.show', compact('user'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = \App\Models\User::with('roles')->findOrFail($id);
        $roles = \App\Models\Role::orderBy('jenis_role')->get();

        if (! $user) {
            return redirect()->route('users.index')->with('error', 'User tidak ditemukan.');
        } elseif ($user->roles->id === 1) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat mengedit Superadmin.');
        } else {
            return view('users.edit', compact('user', 'roles'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        Gate::authorize('update', $user);

        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|min:3|unique:users,username,'.$id.'|regex:/^\S+$/',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'required|max:15|unique:users,phone,'.$id,
            'role' => $this->roleRules($request),
            'password' => 'required_if:change_password,YA|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            'password_confirmation' => 'required_if:change_password,YA',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'username.required' => 'Username tidak boleh kosong.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.unique' => 'Username sudah terdaftar.',
            'username.regex' => 'Username tidak boleh mengandung spasi.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'phone.unique' => 'Nomor telepon sudah terdaftar.',
            'role.required' => 'Role harus dipilih.',
            'role.exists' => 'Role tidak valid.',
            'role.not_in' => 'Hanya Superadmin yang boleh memberikan role Superadmin.',
            'password.required_if' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex' => 'Password harus mengandung setidaknya satu huruf besar, satu angka, dan satu karakter khusus.',
            'password_confirmation.required_if' => 'Konfirmasi password tidak boleh kosong.',
        ]);

        // Data yang akan di-update
        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'roleid' => $request->role,
            'status_account' => null,
        ];

        // Jika ada request untuk ganti password
        if ($request->has('change_password') && $request->change_password) {
            $request->validate([
                'password' => 'required|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'password_confirmation' => 'required',
            ], [
                'password.required' => 'Password tidak boleh kosong.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.regex' => 'Password harus mengandung setidaknya satu huruf besar, satu angka, dan satu karakter khusus.',
                'password_confirmation.required' => 'Konfirmasi password tidak boleh kosong.',
            ]);

            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil memperbarui pengguna.',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil memperbarui pengguna: '.$user->name,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Change user status.
     */
    public function update_status(Request $request, string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        Gate::authorize('update', $user);

        $user->status_account = $request->status;
        $user->save();

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil memperbarui status pengguna.',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil memperbarui status pengguna: '.$user->name.' menjadi '.$request->status,
        ]);

        return back()->with('success', 'Status akun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        if ($user->roles->id === 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus Superadmin.');
        }

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        // Hapus foto profile jika ada
        if ($user->foto) {
            Storage::disk('public')->delete($user->fotoPath());
        }

        $user->delete();

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Berhasil menghapus pengguna.',
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil menghapus pengguna: '.$user->name,
        ]);

        return back()->with('success', 'User berhasil dihapus.');
    }

    /** Role Superadmin hanya boleh diberikan oleh Superadmin */
    private function roleRules(Request $request): array
    {
        return [
            'required',
            'exists:role,id',
            Rule::when(! $request->user()->isSuperadmin(), [Rule::notIn([\App\Models\User::ROLE_SUPERADMIN])]),
        ];
    }
}
