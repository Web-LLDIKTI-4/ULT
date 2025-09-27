<x-app-login>
    <x-slot:title>Atur Ulang Kata Sandi</x-slot:title>
    <x-slot:text_header>Atur Ulang Kata Sandi</x-slot:text_header>

    <form action="{{ route('forgot-password.update') }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="token" value="{{ $token ?? '' }}">
        <input type="hidden" name="email" value="{{ request('email') }}">
        <div class="form-group">
            <label class="form-label"><i class="ti ti-lock"></i> Password Baru</label>
            <input id="form-password" type="password" name="password" class="form-input @error('password') is-invalid @enderror"
                placeholder="Masukkan password baru Anda" value="{{ old('password') }}" autocomplete="new-password" oninput="validatePassword()" required>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Confirm Password -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-lock"></i> Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-input @error('password_confirmation') is-invalid @enderror"
                placeholder="Masukkan konfirmasi password baru Anda" value="{{ old('password_confirmation') }}" required>
            @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password Strength Progress & Validation -->
        <div class="mt-2">
            <div class="progress" style="height: 6px;">
                <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: #dc3545;"></div>
            </div>
            <ul class="list-unstyled mt-2 mb-0" style="font-size: 0.95rem;">
                <li id="pw-length" class="text-danger"><i class="ti ti-x"></i> Minimal 8 karakter</li>
                <li id="pw-uppercase" class="text-danger"><i class="ti ti-x"></i> Minimal 1 huruf besar</li>
                <li id="pw-number" class="text-danger"><i class="ti ti-x"></i> Minimal 1 angka</li>
                <li id="pw-symbol" class="text-danger"><i class="ti ti-x"></i> Minimal 1 simbol</li>
            </ul>
        </div>

        <!-- Tombol -->
        <x-button
            type="submit"
            class="auth-btn w-100 mt-5"
            theme_color="{{ $setting->theme_color }}"
            id="forgotPasswordButton"
            component_type="loading"
        >
            Konfirmasi Password
        </x-button>
    </form>
    <!-- Link ke Halaman Login -->
    <div class="text-center mt-3"></div>
        <a href="{{ route('login') }}" class="text-decoration-none text-muted">
            <i class="ti ti-arrow-left"></i> Kembali ke Halaman Login
        </a>
    </div>
</x-app-login>