<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $showNumericCaptcha = session('captcha_fallback_register', false);
        return view('auth.register', compact('showNumericCaptcha'));
    }

    public function store(Request $request)
    {
        $fallbackActive = session('captcha_fallback_register', false);

        $rules = [
            'name' => 'required|string|max:100',
            'username' => 'required|string|min:8',
            'email' => 'required|email',
            'phone' => ['required','max:15'],
            'password' => ['required','min:8','regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/']
        ];
        $messages = [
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
            'password.regex' => 'Password harus mengandung setidaknya satu huruf kapital, satu angka, dan satu karakter khusus.'
        ];

        if ($fallbackActive) {
            $rules['captcha'] = 'required|captcha';
            $messages['captcha.required'] = 'Captcha wajib diisi.';
            $messages['captcha.captcha'] = 'Captcha tidak valid.';
        } else {
            $rules['g-recaptcha-response'] = 'required';
            $messages['g-recaptcha-response.required'] = 'Verifikasi CAPTCHA wajib diisi.';
        }

        $credentials = $request->validate($rules, $messages);

        if (!$fallbackActive) {
            $token = $request->input('g-recaptcha-response');
            $secret = config('services.recaptcha.secret_key');
            $minScore = config('recaptcha.minimum_score', 0.3);
            $debug = config('app.debug') || env('RECAPTCHA_DEBUG', false);
            if (!$token || !$secret) {
                session(['recaptcha_fail_count_register' => session('recaptcha_fail_count_register', 0) + 1]);
                if (session('recaptcha_fail_count_register') >= 2) session(['captcha_fallback_register' => true]);
                return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($request->except('password'));
            }
            try {
                $resp = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip()
                ]);
                if ($resp->failed()) {
                    session(['recaptcha_fail_count_register' => session('recaptcha_fail_count_register', 0) + 1]);
                    if (session('recaptcha_fail_count_register') >= 2) session(['captcha_fallback_register' => true]);
                    return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($request->except('password'));
                }
                $data = $resp->json();
                if ($debug) Log::info('Register reCAPTCHA', $data);
                if (empty($data['success']) || ($data['action'] ?? '') !== 'register' || (isset($data['score']) && $data['score'] < $minScore)) {
                    session(['recaptcha_fail_count_register' => session('recaptcha_fail_count_register', 0) + 1]);
                    if (session('recaptcha_fail_count_register') >= 2) session(['captcha_fallback_register' => true]);
                    return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($request->except('password'));
                }
            } catch (\Throwable $e) {
                if ($debug) Log::error('Register reCAPTCHA exception', ['message' => $e->getMessage()]);
                session(['recaptcha_fail_count_register' => session('recaptcha_fail_count_register', 0) + 1]);
                if (session('recaptcha_fail_count_register') >= 2) session(['captcha_fallback_register' => true]);
                return back()->with('error', 'Verifikasi CAPTCHA gagal.')->withInput($request->except('password'));
            }
        }

        $exists = User::where('email', $credentials['email'])->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        $user = User::create([
            'roleid' => 6,
            'name' => $credentials['name'],
            'username' => $credentials['username'],
            'email' => $credentials['email'],
            'phone' => $credentials['phone'],
            'password' => Hash::make($credentials['password'])
        ]);

        session()->forget(['recaptcha_fail_count_register','captcha_fallback_register']);

        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with([
            'email' => $user->email,
            'success' => 'Pendaftaran berhasil! Silakan periksa email Anda untuk tautan verifikasi.'
        ]);
    }
}
