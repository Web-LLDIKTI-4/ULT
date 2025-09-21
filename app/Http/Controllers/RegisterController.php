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
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // validasi form termasuk reCAPTCHA
        $credentials = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|min:8',
            'email' => 'required|email',
            'phone' => [
                'required',
                'max:15'
            ],
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ],
            'g-recaptcha-response' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'username.required' => 'Username tidak boleh kosong.',
            'username.string' => 'Username harus berupa teks.',
            'username.min' => 'Username minimal 8 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.max' => 'Nomor telepon maksimal 15 digit.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung setidaknya satu huruf kapital, satu angka, dan satu karakter khusus.',
            'g-recaptcha-response.required' => 'Verifikasi CAPTCHA wajib diisi.'
        ]);

        $exists = User::where('email', $credentials['email'])->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        // Proses pendaftaran pengguna
        $user = User::create([
            'roleid' => 6, // Asumsikan 5 adalah ID untuk 'PENGUSUL'
            'name' => $credentials['name'],
            'username' => $credentials['username'],
            'email' => $credentials['email'],
            'phone' => $credentials['phone'], // Tambahkan nomor telepon jika ada
            'password' => Hash::make($credentials['password'])
        ]);

        // Auth::login($user);

        // Trigger email verification
        $user->sendEmailVerificationNotification();

        // Redirect ke dashboard atau halaman yang diinginkan
        return redirect()->route('verification.notice')->with([
            'email' => $user->email,
            'success' => 'Pendaftaran berhasil! Silakan periksa email Anda untuk tautan verifikasi.'
        ]);
    }
}
