<x-app-login>
    <x-slot:title>Login - {{ $setting->app_name_singkatan }} {{ $setting->instansi_singkatan }}</x-slot:title>
    <x-slot:text_header>Silahkan Login untuk masuk ke Dashboard</x-slot:text_header>

    <form action="{{ route('login.authenticate') }}" method="POST" id="loginForm">
        @csrf

        <!-- Username -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-user"></i> Username</label>
            <input type="text" name="username" class="form-input @error('username') is-invalid @enderror"
                placeholder="Masukkan username Anda" value="{{ old('username') }}" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label class="form-label"><i class="ti ti-lock"></i> Password</label>
            <div class="password-wrapper">
                <input type="password" name="password"
                    class="form-input @error('password') is-invalid @enderror" id="loginPassword"
                    placeholder="Masukkan password Anda" required>
                <button type="button" class="password-toggle" id="togglePasswordBtn"
                    style="display: none;">
                    <i class="ti ti-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Hidden input untuk validasi hybrid CAPTCHA -->
        <input type="hidden" name="hybrid_captcha" value="1">

        <!-- reCAPTCHA v3 Token -->
        <input type="hidden" name="g-recaptcha-response" id="gRecaptchaToken">

        <!-- Numeric CAPTCHA (tampil jika reCAPTCHA v3 gagal) -->
        <div class="form-group captcha-row {{ $showNumericCaptcha ? 'show' : '' }}">
            <label class="form-label"><i class="ti ti-shield-check"></i> Kode Verifikasi</label>
            <div class="d-flex align-items-center mb-2">
                <img src="{{ captcha_src('flat') }}" alt="captcha" id="captcha-img" style="height: 42px; border-radius: 6px; border: 1px solid #e5e7eb;">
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

        <div class="d-flex justify-content-between align-items-start mb-3">
            <!-- Checkbox Ingat Saya -->
            <div class="checkbox-group">
                <input type="checkbox" class="checkbox" id="remember" name="remember">
                <label for="remember" class="checkbox-label">Ingat Saya</label>
            </div>

            {{-- <!-- Link Lupa Password -->
            <div>
                <a href="{{ route('forgot-password.index') }}" class="text-decoration-none">Lupa Password?</a>
            </div> --}}
        </div>

        <x-button 
            id="loginButton"
            type="submit" 
            class="auth-btn mt-5"
            theme_color="{{ $setting->theme_color }}"
            component_type="loading"
        >
            <i class="ti ti-login-2"></i>
            LOGIN
        </x-button>
    </form>

    {{-- <small class="text-center d-block">
        Jika ingin mengajukan audiensi, silahkan <a href="{{ route('register.index') }}" class="text-decoration-none">Daftar disini</a>.
    </small> --}}
</x-app-login>
