<x-app-login>
    <x-slot:title>Lupa Password</x-slot:title>
    <x-slot:text_header>Masukkan email Anda untuk mereset password</x-slot:text_header>

    <form action="{{ route('forgot-password.email') }}" method="POST">
        {{-- CSRF Token --}}
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-mail"></i> Email</label>
            <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol -->
        <x-button
            type="submit"
            class="auth-btn w-100"
            theme_color="{{ $setting->theme_color }}"
            id="forgotPasswordButton"
            component_type="loading"
        >
            Kirim Link Reset Password
        </x-button>
        <!-- Link ke Halaman Login -->
        <div class="text-center mt-3"></div>
            <a href="{{ route('login') }}" class="text-decoration-none text-muted text-primary">
                <i class="ti ti-arrow-left"></i> Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-app-login>