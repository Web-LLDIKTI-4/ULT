<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = Settings::first();
        return view('auth.register', compact('setting'));
    }

    public function store(Request $request)
    {
        // validasi form termasuk reCAPTCHA
        $credentials = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ],
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung minimal 1 huruf besar, angka, dan simbol.'
        ]);

        $exists = User::where('email', $credentials['email'])->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        // Proses pendaftaran pengguna
        $user = User::create([
            'roleid' => 2, // Asumsikan 2 adalah ID untuk 'PENGGUNA'
            'name' => $credentials['name'],
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
        ]);

        // Jika pendaftaran berhasil, login pengguna
        Auth::login($user);

        // Redirect ke dashboard atau halaman yang diinginkan
        return redirect()->route('dashboard.index')->with('success', 'Pendaftaran berhasil, selamat datang!');
    }
}
