<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Login form.
     */
    public function login(): View
{
        // tampilkan form login
        $setting = \App\Models\Settings::first();
        return view('auth.login', compact('setting'));
    }

    /**
     * Login authentication.
     */
    public function authenticate(Request $request): RedirectResponse
{
    // validasi form termasuk reCAPTCHA
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'g-recaptcha-response' => 'required|recaptcha',
    ], [
        'email.required' => 'Email tidak boleh kosong.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password tidak boleh kosong.',
        'g-recaptcha-response.required' => 'Verifikasi CAPTCHA wajib diisi.',
        'g-recaptcha-response.captcha' => 'Verifikasi CAPTCHA gagal. Coba lagi.',
    ]);

    // jika login berhasil
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Periksa role pengguna dan arahkan ke dashboard yang sesuai
        // if ($user->role) { // Pastikan role tidak null
        //     switch ($user->role->jenis_role) {
        //         case 'OPERATOR WHATSAPP':
        //             return redirect()->intended(route('dashboard.whatsapp.index')); // Sesuaikan dengan nama route Anda
        //             break;
        //         default:
        //             return redirect()->intended(route('dashboard.index')); // Default jika role tidak terdaftar atau tidak memiliki dashboard spesifik
        //             break;
        //     }
        // }

        // Jika user tidak memiliki role atau role tidak terdefinisi
        // return redirect()->intended(route('login'));
        return redirect()->route('dashboard.index');
    }

    // jika login gagal
    return back()->with('error', 'Email atau Password salah. Cek kembali Email dan Password Anda.');
}

    /**
     * Logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // redirect ke halaman login dan tampilkan pesan berhasil logout
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}