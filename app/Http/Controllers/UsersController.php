<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $roles = \App\Models\Role::all();

        $query = $request->query('query');
        $limit = $request->query('limit', 5);
        $role = $request->query('role');
        $status = $request->query('status');

        $users = \App\Models\User::with('roles')
            ->when($query, function($q) use ($query) {
                $q->where(function($sub) use ($query) {
                    $sub->where('username', 'like', '%' . $query . '%')
                        ->orwhere('name', 'like', '%' . $query . '%')
                        ->orWhere('email', 'like', '%' . $query . '%');
                });
            })
            ->when($role, function($q) use ($role) {
                $q->whereHas('roles', function($r) use ($role) {
                    $r->where('id', $role);
                });
            })
            ->when($status, function($q) use ($status) {
                $q->where('status_account', $status);
            })
            ->where('roleid', '!=', 6) // Exclude users with roleid 6 (PENGUSUL)
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Display a listing of users with the 'PENGUSUL' role.
     */
    public function pengusul(Request $request)
    {
        $query = $request->query('query');
        $limit = $request->query('limit', 5);
        $status = $request->query('status');

        $users = \App\Models\User::with('roles')
            ->when($query, function($q) use ($query) {
                $q->where(function($sub) use ($query) {
                    $sub->where('username', 'like', '%' . $query . '%')
                        ->orWhere('name', 'like', '%' . $query . '%')
                        ->orWhere('email', 'like', '%' . $query . '%');
                });
            })
            ->when($status, function($q) use ($status) {
                $q->where('status_account', $status);
            })
            ->where('roleid', 6) // Ambil hanya pengguna dengan roleid 6 (PENGUSUL)
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('users.pengusul', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \App\Models\Role::get();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|max:15',
            'role' => 'required|exists:role,id',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'role.required' => 'Role harus dipilih.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password_confirmation.required' => 'Konfirmasi password tidak boleh kosong.'
        ]);


        $existingUser = \App\Models\User::where(function($query) use ($request) {
            $query->where('username', $request->username)
            ->orWhere('email', $request->email)
            ->orWhere('phone', $request->phone);
        })->first();

        if ($existingUser) {
            $errors = [];
            if ($existingUser->username === $request->username) {
                $errors['username'] = 'Username sudah tersedia!';
            }
            if ($existingUser->email === $request->email) {
                $errors['email'] = 'Email sudah tersedia!';
            }
            if ($existingUser->phone === $request->phone) {
                $errors['phone'] = 'Nomor telepon sudah tersedia!';
            }
            return back()->withErrors($errors)->withInput();
        }

        // Proses pendaftaran pengguna
        $user = \App\Models\User::create([
            'roleid' => $request->role, // Asumsikan 2 adalah ID untuk 'PENGGUNA'
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone, // Tambahkan nomor telepon jika ada
            'status_account' => $request->status, // Tambahkan status akun jika ada
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('users.create')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = \App\Models\User::with('roles')->findOrFail($id);

        if (!$user) {
            return redirect()->route('users.index')->with('error', 'User tidak ditemukan.');
        } elseif ($user->roles->id === 1) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat melihat detail Superadmin.');
        } else {
            return view('users.detail', compact('user'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = \App\Models\User::with('roles')->findOrFail($id);
        $roles = \App\Models\Role::get();

        if (!$user) {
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
        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|min:8',
            'phone' => 'required|max:15',
            'role' => 'required|exists:role,id'
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'username.required' => 'Username tidak boleh kosong.',
            'username.min' => 'Username minimal 8 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'role.required' => 'Role harus dipilih.'
        ]);

        // Cek apakah email atau phone sudah digunakan oleh user lain
        $existingUser = \App\Models\User::where(function($query) use ($request, $id) {
            $query->where('username', $request->username)
                ->orWhere('email', $request->email)
                ->orWhere('phone', $request->phone);
        })->where('id', '!=', $id)->first();

        // Jika ada user lain dengan email atau phone yang sama, tampilkan error
        if ($existingUser) {
            $errors = [];
            if ($existingUser->username === $request->username) {
                $errors['username'] = 'Username sudah tersedia!';
            }
            if ($existingUser->email === $request->email) {
                $errors['email'] = 'Email sudah tersedia!';
            }
            if ($existingUser->phone === $request->phone) {
                $errors['phone'] = 'Nomor telepon sudah tersedia!';
            }
            return back()->withErrors($errors)->withInput();
        }

        $user = \App\Models\User::findOrFail($id);

        if ($request->has('change_password') && $request->change_password) {
            $request->validate([
                'password' => 'required|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'password_confirmation' => 'required'
            ], [
                'password.required' => 'Password tidak boleh kosong.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.regex' => 'Password harus mengandung setidaknya satu huruf besar, satu angka, dan satu karakter khusus.',
                'password_confirmation.required' => 'Konfirmasi password tidak boleh kosong.'
            ]);

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'roleid' => $request->role,
                'status_account' => $request->status,
                'password' => Hash::make($request->password)
            ]);
        }

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'roleid' => $request->role,
            'status_account' => $request->status
        ]);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Change user status.
     */
    public function update_status(Request $request, string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status_account = $request->status;
        $user->save();
        return back()->with('success', 'Status akun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $user = \App\Models\User::findOrFail($id);
        if ($user->roles->id === 1) {
            return redirect()->back()->withErrors(['error' => 'Tidak dapat menghapus Superadmin.']);
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
