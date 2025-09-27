<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Login form.
     */
    public function login(): View
    {
        $showNumericCaptcha = session('captcha_fallback', false);
        return view('auth.login', compact('showNumericCaptcha'));
    }

    /**
     * Login authentication.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // Validasi dasar kredensial
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username tidak boleh kosong.',
            'password.required' => 'Password tidak boleh kosong.',
        ]);

        $fallbackActive = session('captcha_fallback', false);

        if ($fallbackActive) {
            // Saat fallback aktif, jangan wajibkan reCAPTCHA v3; pakai numeric captcha
            $request->validate([
                'captcha' => 'required|captcha'
            ], [
                'captcha.required' => 'Captcha wajib diisi.',
                'captcha.captcha'  => 'Captcha tidak valid.'
            ]);
        } else {
            // Saat fallback tidak aktif, wajibkan token reCAPTCHA v3
            $request->validate([
                'g-recaptcha-response' => 'required'
            ], [
                'g-recaptcha-response.required' => 'Verifikasi CAPTCHA wajib diisi.'
            ]);

            $backInput = $request->only('username');
            $token    = $request->input('g-recaptcha-response');
            $secret   = config('services.recaptcha.secret_key');
            $minScore = config('recaptcha.minimum_score', 0.3);
            $debug    = config('app.debug') || env('RECAPTCHA_DEBUG', false);

            if (!$token || !$secret) {
                session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                if (session('recaptcha_fail_count') >= 2) session(['captcha_fallback' => true]);
                return back()->with('error', (!$token ? 'Token CAPTCHA tidak ditemukan.' : 'Konfigurasi CAPTCHA belum lengkap.'))->withInput($backInput);
            }

            try {
                $resp = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip()
                ]);
                if ($resp->failed()) {
                    if ($debug) Log::error('reCAPTCHA request gagal', ['status' => $resp->status(), 'body' => $resp->body()]);
                    session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                    if (session('recaptcha_fail_count') >= 2) session(['captcha_fallback' => true]);
                    return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($backInput);
                }
                $data  = $resp->json();
                if ($debug) Log::info('reCAPTCHA response', $data);
                if (empty($data['success']) || ($data['action'] ?? '') !== 'login' || (isset($data['score']) && $data['score'] < $minScore)) {
                    session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                    if (session('recaptcha_fail_count') >= 2) session(['captcha_fallback' => true]);
                    return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($backInput);
                }
            } catch (\Throwable $e) {
                if ($debug) Log::error('reCAPTCHA exception', ['message' => $e->getMessage()]);
                session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                if (session('recaptcha_fail_count') >= 2) session(['captcha_fallback' => true]);
                return back()->with('error', 'Gagal memverifikasi CAPTCHA.')->withInput($backInput);
            }
        }

        // Ambil user berdasarkan username
        $user = \App\Models\User::where('username', $request->input('username'))->first();
        // Cek status akun sebelum autentikasi
        if ($user && $user->roleid === 6 && $user->status_account === 'inactive') {
            return back()->with('error', 'Email anda belum terverifikasi.');
        }

        // Proses autentikasi
        if (Auth::attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();
            // reset counters on success
            session()->forget(['recaptcha_fail_count', 'captcha_fallback']);
            $user = Auth::user();

            // Jika user memiliki role
            if ($user->roles && $user->roles->id) {
                switch ($user->roles->id) {
                    case 1: // SUPERADMIN
                        return redirect()->route('superadmin.index');
                    case 2: // Sekretaris
                        return redirect()->route('sekretaris.index');
                    case 3: // Operator Layanan
                        return redirect()->route('operator-pengaduan.index');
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