<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->app_name }}">
    <meta name="author" content="{{ $setting->app_name }}">

    {{-- Title --}}
    <title>Register - {{ $setting->app_name }}</title>

    {{-- Favicon icon --}}
    <link rel="shortcut icon" href="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" type="image/x-icon">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    {{-- Page CSS --}}
    <link rel="stylesheet" href="{{ asset('css/page-auth.css') }}">

    <style>
        .toggle-password-btn {
            display: none;
        }

        .login-background {
            position: relative;
            min-height: 100vh;
            overflow-y: auto;
        }

        .login-background::before {
            content: "";
            background-image: url('{{ safe_image_url($setting->background_image, "images", "images/default/bg-image.jpg") }}');
            background-size: cover;
            background-position: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.4;
            z-index: 0;
        }

        .container-fluid {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            /* remove fixed height to allow growth */
        }

        @media (max-width: 767.98px) {
            .container-fluid.min-vh-100 {
                align-items: flex-start !important;
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .row.w-100 {
                max-height: none;
            }

            .col-12.col-md-6 {
                padding: 2rem 1.25rem !important;
            }
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" defer></script>
</head>

<body class="login-background" style="background-color: {{ $setting->theme_color }};">
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 bg-white rounded-4 shadow overflow-hidden" style="max-width: 1200px;">

            <!-- Kolom Kiri -->
            <div class="col-12 col-md-6 d-flex flex-column justify-content-center align-items-center text-center p-5">
                <div style="max-width: 200px; margin-bottom: 20px;">
                    <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Logo Instansi" class="img-fluid" style="width: 100%; height: auto;">
                </div>
                <h4 class="fw-bold mb-2">
                    Selamat Datang
                </h4>
            </div>


            <!-- Kolom Kanan - Form Login -->
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center bg-light h-100 p-4">
                <div class="card shadow w-100 border-0" style="max-width: 500px; border-radius: 1rem;">
                    <div class="card-body px-4 py-4">
                        <!-- Judul -->
                        <div class="text-center fs-6" style="color: {{ $setting->theme_color }};">{{ $setting->app_name }}</div>
                        <div class="text-center text-muted mb-4">Silahkan Register Akun Anda</div>

                        <!-- Alert -->
                        <x-alert></x-alert>

                        <!-- Form -->
                        <form action="{{ route('register.store') }}" method="POST" class="d-flex flex-column gap-3" id="registerForm">
                            {{-- CSRF Token --}}
                            @csrf

                            <!-- Name -->
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}">
                                <label><i class="ti ti-user"></i> <span class="ps-2">Nama Lengkap</span></label>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex flex-column flex-md-row gap-3">
                                <!-- Email -->
                                <div class="form-floating col">
                                    <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}">
                                    <label><i class="ti ti-mail"></i> <span class="ps-2">Email</span></label>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div class="form-floating col">
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Nomor Telepon +62" value="{{ old('phone') }}">
                                    <label><i class="ti ti-phone"></i> <span class="ps-2">Nomor Telepon +62</span></label>
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-md-row gap-3">
                                <!-- Username -->
                                <div class="form-floating col">
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username" value="{{ old('username') }}">
                                    <label><i class="ti ti-users"></i> <span class="ps-2">Username</span></label>
                                    @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex flex-column col">
                                    <!-- Password -->
                                    <div class="form-floating position-relative">
                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control toggle-password @error('password') is-invalid @enderror"
                                            placeholder="Password"
                                            id="form-password"
                                            oninput="validatePassword()">
                                        <label for="form-password"><i class="ti ti-lock"></i> <span class="ps-2">Password</span></label>

                                        {{-- Icon mata --}}
                                        <span
                                            class="position-absolute d-flex align-items-center justify-content-center toggle-password-btn"
                                            style="top: 0; bottom: 0; right: 0.75rem; height: 100%; cursor: pointer; z-index: 10;">
                                            <i id="eyeIcon" class="ti ti-eye" style="font-size: 1.3rem; color:rgb(142, 138, 138);"></i>
                                        </span>
                                    </div>

                                    @error('password')
                                    <div class=" invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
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

                            @if(session('captcha_fallback_register'))
                                <div class="mb-2">
                                    <label class="form-label d-block">Captcha</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ captcha_src('default') }}" id="captchaImageRegister" style="height:50px;" alt="captcha" class="border rounded">
                                        <button type="button" class="btn btn-sm btn-secondary" id="reloadCaptchaRegister">Reload</button>
                                    </div>
                                    <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror" placeholder="Masukkan captcha">
                                    @error('captcha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endif
                            <input type="hidden" name="g-recaptcha-response" id="recaptcha_token_register">

                            <!-- Tombol -->
                            <x-button
                                type="submit"
                                class="btn-primary w-100"
                                id="registerButton"
                                component_type="loading"
                            >
                                Register
                            </x-button>
                        </form>
                        <small class="text-muted d-block text-center mt-3">
                            Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none text-primary">Login di sini</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const form = document.getElementById('registerForm');
            if(!form) return;
            const fallbackActive = {{ session('captcha_fallback_register') ? 'true' : 'false' }};
            form.addEventListener('submit', function(e){
                if(fallbackActive) return; // controller requires captcha input instead
                const siteKey = '{{ config('services.recaptcha.site_key') }}';
                if(window.grecaptcha && grecaptcha.execute){
                    e.preventDefault();
                    grecaptcha.ready(function(){
                        grecaptcha.execute(siteKey, {action: 'register'}).then(function(token){
                            document.getElementById('recaptcha_token_register').value = token;
                            form.submit();
                        }).catch(function(){ form.submit(); });
                    });
                }
            });
            const reloadBtn = document.getElementById('reloadCaptchaRegister');
            if(reloadBtn){
                reloadBtn.addEventListener('click', function(){
                    fetch('{{ route('captcha.reload') }}')
                        .then(r=>r.json())
                        .then(d=>{ document.getElementById('captchaImageRegister').src = d.captcha + '&t=' + Date.now(); })
                        .catch(()=>{ document.getElementById('captchaImageRegister').src='{{ captcha_src('default') }}' + '?' + Math.random(); });
                });
            }
        });
    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/visibility-password.js') }}"></script>
    <script src="{{ asset('js/validated-password.js') }}"></script>
</body>
</html>