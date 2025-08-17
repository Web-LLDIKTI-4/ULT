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
            'g-recaptcha-response.captcha' => 'Verifikasi CAPTCHA gagal. Coba lagi.'
        ]);

        // Ambil user berdasarkan email
        $user = \App\Models\User::where('email', $credentials['email'])->first();
        // Cek status akun sebelum autentikasi
        if ($user && $user->status_account === 'inactive') {
            return back()->with('error', 'Akun anda belum diverifikasi oleh administrator.');
        }

        // Proses autentikasi
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Jika user memiliki role
            if ($user->roles && $user->roles->id) {
                switch ($user->roles->id) {
                    case 1: // SUPERADMIN
                        return redirect()->intended(route('superadmin.index'));
                    case 2: // Sekretaris
                        return redirect()->intended(route('sekretaris.index'));
                    case 3: // Operator
                        return redirect()->intended(route('operator.index'));
                    default:
                        return redirect()->intended(route('pengusul.index'));
                }
            }

            // Jika user tidak memiliki role
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->with('error', 'Anda tidak memiliki akses ke dashboard.');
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