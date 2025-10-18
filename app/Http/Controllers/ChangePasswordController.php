<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.change-password');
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, string $id)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'min:8',
                'confirmed:password_confirmation',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'different:current_password',
            ],
            'password_confirmation' => 'required',
        ], [
            'current_password.required' => 'Kata sandi saat ini tidak boleh kosong.',
            'new_password.required' => 'Kata sandi baru tidak boleh kosong.',
            'new_password.min' => 'Kata sandi baru harus memiliki minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'new_password.regex' => 'Kata sandi baru harus mengandung setidaknya satu huruf besar, satu huruf kecil, dan satu angka.',
            'new_password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
            'password_confirmation.required' => 'Konfirmasi kata sandi tidak boleh kosong.',
        ]);

        $user = auth()->user();

        if (! password_verify($request->current_password, $user->password)) {
            return back()->with('error', 'Kata sandi sebelumnya tidak sesuai.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
