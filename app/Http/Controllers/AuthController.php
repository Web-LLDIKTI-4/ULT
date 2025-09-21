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
        return view('auth.login');
    }

    /**
     * Login authentication.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // validasi form termasuk reCAPTCHA
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ], [
            'username.required' => 'Username tidak boleh kosong.',
            'username.username' => 'Format username tidak valid.',
            'password.required' => 'Password tidak boleh kosong.',
            'g-recaptcha-response.required' => 'Verifikasi CAPTCHA wajib diisi.'
        ]);

        // Ambil user berdasarkan username
        $user = \App\Models\User::where('username', $credentials['username'])->first();
        // Cek status akun sebelum autentikasi
        if ($user && $user->status_account === 'inactive') {
            return back()->with('error', 'Akun anda belum diverifikasi oleh administrator.');
        }

        // Proses autentikasi
        if (Auth::attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Check if email is verified
            if (!$user->hasVerifiedEmail()) {
                // Logout user immediately
                Auth::logout();
                
                // Invalidate session
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                throw ValidationException::withMessages([
                    'email' => 'Your email address is not verified. Please check your email for verification link.',
                ]);
            }

            // Jika user memiliki role
            if ($user->roles && $user->roles->id) {
                switch ($user->roles->id) {
                    case 1: // SUPERADMIN
                        return redirect()->route('superadmin.index');
                    case 2: // Sekretaris
                        return redirect()->route('sekretaris.index');
                    case 3: // Operator Layanan
                        return redirect()->route('operator-layanan.index');
                    case 4: // Operator ULT
                        return redirect()->route('operator-ult.index');
                    case 5: // Kabag
                        return redirect()->route('kabag.index');
                    default:
                        return redirect()->route('pengusul.index');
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