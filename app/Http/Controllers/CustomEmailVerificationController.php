<?php
// app/Http/Controllers/Auth/CustomEmailVerificationController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomEmailVerificationController  extends Controller
{
    public function notice(Request $request)
    {
        $email = session('email') ?? request('email');
        return view('auth.verify-email', compact('email'));
    }

    public function verify(Request $request, $id, $hash)
    {
        // Find user by ID
        $user = User::findOrFail($id);
        
        // Check if hash matches
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('login')->with('error', 'Link verifikasi tidak valid.');
        }
        
        // Check if URL has expired (24 hours default)
        if (!$request->hasValidSignature()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Tautan verifikasi telah kedaluwarsa. Silakan kirim link verifikasi baru.');
        }
        
        // Check if already verified
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('success', 'Email sudah diverifikasi.');
        }
        
        // Mark as verified
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        User::where('id', $user->id)->update(['status_account' => 'active']);
        return redirect()->route('login')->with('success', 'Email berhasil diverifikasi!');
    }

    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if ($user->hasVerifiedEmail()) {
            return back()->with('error', 'Email sudah diverifikasi.');
        }
        
        $user->sendEmailVerificationNotification();

        return back()->with('message', 'Tautan verifikasi telah dikirim ke ' . $request->email);
    }
}
