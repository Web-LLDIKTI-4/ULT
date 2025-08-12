<?php

namespace App\Http\Controllers;

use App\Models\Settings;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = Settings::first();
        return view('auth.forgot-password', compact('setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
            return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
        }

        return back()->withErrors(['email' => 'Email tidak ditemukan atau gagal mengirim link.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $setting = Settings::first();
        $token = $id;
        $email = request('email');
        return view('auth.reset-password', compact('setting', 'token', 'email'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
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
                'confirmed'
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
            return redirect()->route('login')->with('success', 'Password berhasil diubah.');
        }

        // Tampilkan error pada field email jika user tidak ditemukan
        if ($status === Password::INVALID_USER) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }
        return back()->withErrors(['password' => __($status)]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
