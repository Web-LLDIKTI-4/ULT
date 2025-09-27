<x-app-login>
    <x-slot:title>Link Verifikasi Akun</x-slot:title>
    <x-slot:text_header>Link Verifikasi Akun</x-slot:text_header>

    <p>Silahkan cek email Anda untuk link verifikasi.</p>
    <p>Jika Anda tidak menerima email, klik tombol di bawah ini untuk mengirim ulang.</p>

    <!-- Form -->
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" 
                    value="{{ $email ?? old('email') }}" required>
        </div>
        <x-button 
            id="resend-verification" 
            type="submit" 
            class="auth-btn w-100" 
            theme_color="{{ $setting->theme_color }}"
            component_type="loading"
        >
            <i class="bi bi-envelope"></i> Kirim Ulang Link Verifikasi
        </x-button>

        <!-- Link ke Halaman Login -->
        <div class="text-center mt-3"></div>
            <a href="{{ route('login') }}" class="text-decoration-none text-muted text-primary">
                <i class="ti ti-arrow-left"></i> Kembali ke Halaman Login
            </a>
        </div>
    </form>

</x-app-login>