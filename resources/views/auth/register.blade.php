<x-app-login>
    <x-slot:title>Register - {{ $setting->app_name }}</x-slot:title>
    <x-slot:text_header>Silahkan Daftarkan Akun Anda</x-slot:text_header>

    <form action="{{ route('register.store') }}" method="POST" class="d-flex flex-column gap-3" id="registerForm">
        {{-- CSRF Token --}}
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-user"></i> Nama Lengkap</label>
            <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-mail"></i> Email</label>
            <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-phone"></i> Nomor Telepon +62</label>
            <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                placeholder="Masukkan nomor telepon Anda" value="{{ old('phone') }}" required>
            @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Username -->
        <div class="form-group col">
            <label class="form-label"><i class="ti ti-users"></i> Username</label>
            <input type="text" name="username" class="form-input @error('username') is-invalid @enderror"
                placeholder="Masukkan username Anda" value="{{ old('username') }}" required>
            @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group col">
            <label class="form-label"><i class="ti ti-lock"></i> Password</label>
            <input type="password" name="password" class="form-input @error('password') is-invalid @enderror"
                id="form-password" placeholder="Masukkan password Anda" autocomplete="new-password" oninput="validatePassword()" required>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password Strength Progress & Validation -->
        <div class="mt-2">
            <div class="progress" style="height: 6px;">
                <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: #dc3545;"></div>
            </div>
            <ul class="list-unstyled mt-2 mb-0" style="font-size: 0.95rem; font-size: 0.8rem;">
                <li id="pw-length" class="text-danger"><i class="ti ti-x"></i> Minimal 8 karakter</li>
                <li id="pw-uppercase" class="text-danger"><i class="ti ti-x"></i> Minimal 1 huruf besar</li>
                <li id="pw-number" class="text-danger"><i class="ti ti-x"></i> Minimal 1 angka</li>
                <li id="pw-symbol" class="text-danger"><i class="ti ti-x"></i> Minimal 1 simbol</li>
            </ul>
        </div>

        <!-- Numeric CAPTCHA (tampil jika reCAPTCHA v3 gagal) -->
        <div class="form-group captcha-row {{ $showNumericCaptcha ? 'show' : '' }}">
            <label class="form-label"><i class="ti ti-shield-check"></i> Kode Verifikasi</label>
            <div class="d-flex align-items-center mb-2">
                <img src="{{ captcha_src('flat') }}" alt="captcha" id="captcha-img"
                    style="height: 42px; border-radius: 6px; border: 1px solid #e5e7eb;">
                <button type="button" class="btn btn-outline-secondary btn-sm ms-2" id="reload-captcha">
                    <i class="ti ti-refresh"></i>
                </button>
            </div>
            <input type="text" name="captcha"
                class="form-input @error('captcha') is-invalid @enderror"
                placeholder="Masukkan kode CAPTCHA di atas" value="" autocomplete="off">
            @error('captcha')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @error('hybrid_captcha')
            <div class="invalid-feedback d-block mb-3">
                {{ $message }}
            </div>
        @enderror

        <!-- Tombol -->
        <x-button
            type="submit"
            class="auth-btn"
            theme_color="{{ $setting->theme_color }}"
            id="registerButton"
            component_type="loading"
        >
            <i class="fas fa-user-plus"></i>
            Register
        </x-button>
        <small class="text-muted d-block text-center mt-3">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none text-primary">Masuk</a>.
        </small>
    </form>
</x-app-login>