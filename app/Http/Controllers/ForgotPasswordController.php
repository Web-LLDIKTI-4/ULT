<?php

namespace App\Http\Controllers;

use App\Models\Settings;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;

class ForgotPasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.forgot-password');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
            ],
            [
                'email.required' => 'Email tidak boleh kosong.',
                'email.email' => 'Format email tidak valid.'
            ]
        );

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            // Log Pengguna
            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Berhasil Mengirim Link Reset Password!',
                'ip_address' => $request->ip(),
                'lokasi' => get_location_from_ip($request->ip()),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Mencoba mengirim link reset password ke email: '.$request->email.' dan berhasil.',
            ]);

            return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
        }

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Gagal Mengirim Link Reset Password!',
            'ip_address' => $request->ip(),
            'lokasi' => get_location_from_ip($request->ip()),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Mencoba mengirim link reset password ke email: '.$request->email.', tetapi gagal.',
        ]);

        return back()->withErrors(['email' => 'Email tidak ditemukan atau gagal mengirim link.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $token = $id;
        $email = request('email');
        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'confirmed:password_confirmation'
            ],
            'token' => 'required'
        ]);

        // Email wajib dikirim dari form agar Password::reset bisa mencari user
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'token' => $request->token,
        ];

        $status = Password::reset(
            $credentials,
            function ($user, $password) {
                $user->password = \Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            // Log Pengguna
            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Berhasil Mengubah Password',
                'ip_address' => $request->ip(),
                'lokasi' => get_location_from_ip($request->ip()),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Berhasil Mengubah Password untuk email: '.$request->email.' dan berhasil.',
            ]);

            return redirect()->route('login')->with('success', 'Password berhasil diubah.');
        }

        // Tampilkan error pada field email jika user tidak ditemukan
        if ($status === Password::INVALID_USER) {
            // Log Pengguna
            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Gagal Mengubah Password',
                'ip_address' => $request->ip(),
                'lokasi' => get_location_from_ip($request->ip()),
                'user_agent' => $request->userAgent(),
                'keterangan' => 'Gagal Mengubah Password untuk email: '.$request->email.' karena email tidak ditemukan.',
            ]);
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Log Pengguna
        \App\Models\LogPengguna::create([
            'userid' => Auth::id(),
            'aktivitas' => 'Gagal Mengubah Password',
            'ip_address' => $request->ip(),
            'lokasi' => get_location_from_ip($request->ip()),
            'user_agent' => $request->userAgent(),
            'keterangan' => 'Gagal Mengubah Password untuk email: '.$request->email.' karena token tidak valid.',
        ]);

        return back()->withErrors(['password' => __($status)]);
    }
}
