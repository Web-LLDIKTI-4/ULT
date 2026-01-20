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
        // Get real IP address once at the beginning
        $ipAddress = get_real_ip();
        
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
                'captcha' => 'required|captcha',
            ], [
                'captcha.required' => 'Captcha wajib diisi.',
                'captcha.captcha' => 'Captcha tidak valid.',
            ]);
        } else {
            // Saat fallback tidak aktif, wajibkan token reCAPTCHA v3
            $recaptchaDisabled = env('RECAPTCHA_DISABLE', false);

            if (! $recaptchaDisabled) {
                $request->validate([
                    'g-recaptcha-response' => 'required',
                ], [
                    'g-recaptcha-response.required' => 'Verifikasi CAPTCHA wajib diisi.',
                ]);

                $backInput = $request->only('username');
                $token = $request->input('g-recaptcha-response');
                $secret = config('services.recaptcha.secret_key');
                $minScore = config('recaptcha.minimum_score', 0.3);
                $debug = env('RECAPTCHA_DEBUG', false);

                if (! $token || ! $secret) {
                    session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                    if (session('recaptcha_fail_count') >= 2) {
                        session(['captcha_fallback' => true]);
                    }

                    return back()->with('error', (! $token ? 'Token CAPTCHA tidak ditemukan.' : 'Konfigurasi CAPTCHA belum lengkap.'))->withInput($backInput);
                }

                try {
                    $resp = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => $secret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);
                    if ($resp->failed()) {
                        if ($debug) {
                            Log::error('reCAPTCHA request gagal', ['status' => $resp->status(), 'body' => $resp->body()]);
                        }
                        session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                        if (session('recaptcha_fail_count') >= 2) {
                            session(['captcha_fallback' => true]);
                        }

                        \App\Models\LogPengguna::create([
                            'userid' => null,
                            'aktivitas' => 'Recaptcha Error',
                            'ip_address' => $ipAddress,
                            'lokasi' => get_location_from_ip($ipAddress),
                            'user_agent' => $request->userAgent(),
                            'keterangan' => 'Gagal masuk saat verifikasi reCAPTCHA.',
                        ]);

                        return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($backInput);
                    }
                    $data = $resp->json();
                    if ($debug) {
                        Log::info('reCAPTCHA response', [
                            'data' => $data,
                            'success' => $data['success'] ?? false,
                            'action' => $data['action'] ?? 'tidak ada',
                            'score' => $data['score'] ?? 'tidak ada',
                            'min_score' => $minScore,
                            'errors' => $data['error-codes'] ?? [],
                        ]);
                    }

                    // Debug: Cek kondisi satu per satu
                    $success = ! empty($data['success']);
                    $actionMatch = ($data['action'] ?? '') === 'login';
                    $scoreOk = ! isset($data['score']) || $data['score'] >= $minScore;

                    if ($debug) {
                        Log::info('reCAPTCHA validation check', [
                            'success' => $success,
                            'action_match' => $actionMatch,
                            'score_ok' => $scoreOk,
                            'final_result' => $success && $actionMatch && $scoreOk,
                        ]);
                    }

                    if (! $success || ! $actionMatch || ! $scoreOk) {
                        session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                        if (session('recaptcha_fail_count') >= 2) {
                            session(['captcha_fallback' => true]);
                        }

                        $errorMsg = 'Verifikasi CAPTCHA gagal.';
                        if ($debug) {
                            if (! $success) {
                                $errorMsg .= ' (Success: false)';
                            }
                            if (! $actionMatch) {
                                $errorMsg .= ' (Action tidak cocok)';
                            }
                            if (! $scoreOk) {
                                $errorMsg .= ' (Score terlalu rendah: '.($data['score'] ?? 'N/A').')';
                            }
                        }

                        \App\Models\LogPengguna::create([
                            'userid' => null,
                            'aktivitas' => 'Recaptcha Error',
                            'ip_address' => $ipAddress,
                            'lokasi' => get_location_from_ip($ipAddress),
                            'user_agent' => $request->userAgent(),
                            'keterangan' => 'Gagal masuk saat verifikasi reCAPTCHA: '.$errorMsg,
                        ]);

                        return back()->with('error', $errorMsg)->withInput($backInput);
                    }
                } catch (\Throwable $e) {
                    if ($debug) {
                        Log::error('reCAPTCHA exception', ['message' => $e->getMessage()]);
                    }

                    session(['recaptcha_fail_count' => session('recaptcha_fail_count', 0) + 1]);
                    if (session('recaptcha_fail_count') >= 2) {
                        session(['captcha_fallback' => true]);
                    }

                    \App\Models\LogPengguna::create([
                        'userid' => null,
                        'aktivitas' => 'Recaptcha Error',
                        'ip_address' => $ipAddress,
                        'lokasi' => get_location_from_ip($ipAddress),
                        'user_agent' => $request->userAgent(),
                        'keterangan' => 'Gagal masuk saat verifikasi reCAPTCHA: '.$e->getMessage(),
                    ]);

                    return back()->with('error', 'Gagal memverifikasi CAPTCHA.')->withInput($backInput);
                }
            } // Penutup untuk if (!$recaptchaDisabled)
        }

        // Ambil user berdasarkan username
        $user = \App\Models\User::where('username', $request->input('username'))->first();
        // Cek status akun sebelum autentikasi
        // if ($user && $user->roleid === 6 && $user->status_account === 'inactive') {
        //     return back()->with('error', 'Email anda belum terverifikasi.');
        // }

        // Proses autentikasi
        $remember = $request->filled('remember'); // Cek apakah checkbox "Ingat Saya" dicentang

        if (Auth::attempt($request->only('username', 'password'), $remember)) {
            $request->session()->regenerate();

            // reset counters on success
            session()->forget(['recaptcha_fail_count', 'captcha_fallback']);
            $user = Auth::user();

            // Jika user memiliki role
            if ($user->roles && $user->roleid) {
                \App\Models\LogPengguna::create([
                    'userid' => $user->id,
                    'aktivitas' => 'Berhasil Masuk',
                    'ip_address' => $ipAddress,
                    'lokasi' => get_location_from_ip($ipAddress),
                    'user_agent' => $request->userAgent(),
                    'keterangan' => 'Berhasil masuk ke dashboard.',
                ]);

                return redirect()->route('dashboard.index');
                // switch ($user->roleid) {
                //     case 1: // SUPERADMIN
                //     case 2: // Sekretaris
                //     case 3: // Operator Layanan
                //     case 4: // Operator ULT
                //     case 5: // KABAG
                //     case 7: // Admin Pengaduan dan ULT
                //         return redirect()->route('dashboard.index');
                //     default:
                //         return redirect()->route('pengusul.index');
                // }
            }

            // Jika user tidak memiliki role
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            \App\Models\LogPengguna::create([
                'userid' => null,
                'aktivitas' => 'Gagal Masuk',
                'ip_address' => $ipAddress,
                'lokasi' => get_location_from_ip($ipAddress),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Gagal masuk ke dashboard karena tidak memiliki akses role.',
            ]);

            return back()->with('error', 'Anda tidak memiliki akses ke dashboard.');
        }

        // jika login gagal
        \App\Models\LogPengguna::create([
            'userid' => null,
            'aktivitas' => 'Gagal Masuk',
            'ip_address' => $ipAddress,
            'lokasi' => get_location_from_ip($ipAddress),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Gagal masuk ke dashboard, Email atau Password salah.',
        ]);

        return back()->with('error', 'Email atau Password salah. Cek kembali Email dan Password Anda.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Get real IP address
        $ipAddress = get_real_ip();

        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Keluar',
            'ip_address' => $ipAddress,
            'lokasi' => get_location_from_ip($ipAddress),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Berhasil keluar dari sistem.',
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // redirect ke halaman login dan tampilkan pesan berhasil logout
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
