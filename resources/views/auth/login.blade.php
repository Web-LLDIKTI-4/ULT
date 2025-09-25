<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->app_name }}">
    <meta name="author" content="{{ $setting->app_name }}">

    {{-- Title --}}
    <title>Login - {{ $setting->app_name }}</title>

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
            /* Atur tingkat transparansi */
            z-index: 0;
        }

        .container-fluid { 
            position: relative;
            z-index: 1;
            /* Pastikan kontennya tetap di atas background */
        }

        @media (max-width: 767.98px) {
            .row.w-100 { max-height: none; }
            .col-12.col-md-5 { padding: 2rem 1.25rem !important; }
        }
    </style>

    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" defer></script>
</head>

<body class="login-background" style="background-color: {{ $setting->theme_color }};">
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 bg-white rounded-4 shadow overflow-hidden" style="max-width: 960px;">

            <!-- Kolom Kiri -->
            <div class="col-12 col-md-7 d-flex flex-column justify-content-center align-items-center text-center p-5">
                <div style="max-width: 200px; margin-bottom: 20px;">
                    <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Logo Instansi" class="img-fluid" style="width: 100%; height: auto;">
                </div>
                <h4 class="fw-bold mb-2">
                    Selamat Datang
                </h4>
            </div>


            <!-- Kolom Kanan - Form Login -->
            <div class="col-12 col-md-5 d-flex align-items-center justify-content-center bg-light h-100 p-4">
                <div class="card shadow w-100 border-0" style="max-width: 400px; border-radius: 1rem;">
                    <div class="card-body px-4 py-4">
                        <!-- Judul -->
                        <div class="text-center fs-6" style="color: {{ $setting->theme_color }};">{{ $setting->app_name }}</div>
                        <div class="text-center text-muted mb-4">Silahkan Login untuk masuk ke Dashboard</div>

                        <!-- Alert -->
                        <x-alert />

                        <!-- Form -->
                        <form action="{{ route('login.authenticate') }}" method="POST" id="loginForm">
                            {{-- CSRF Token --}}
                            @csrf

                            <!-- Username -->
                            <div class="form-floating mb-3">
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username" value="{{ old('username') }}">
                                <label><i class="ti ti-user"></i> <span class="ps-2">Username</span></label>
                                @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-floating mb-3 position-relative">
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control toggle-password @error('password') is-invalid @enderror"
                                    placeholder="Password"
                                    id="form-password">
                                <label for="form-password"><i class="ti ti-lock"></i> <span class="ps-2">Password</span></label>

                                {{-- Icon mata --}}
                                <span
                                    class="position-absolute d-flex align-items-center justify-content-center toggle-password-btn"
                                    style="top: 0; bottom: 0; right: 0.75rem; height: 100%; cursor: pointer; z-index: 10;">
                                    <i id="eyeIcon" class="ti ti-eye" style="font-size: 1.3rem; color:rgb(142, 138, 138);"></i>
                                </span>


                                @error('password')
                                <div class=" invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            @if(session('captcha_fallback'))
                                <div class="mb-3">
                                    <label class="form-label d-block">Captcha</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ captcha_src('default') }}" id="captchaImage" style="height:50px;" alt="captcha" class="border rounded">
                                        <button type="button" class="btn btn-sm btn-secondary" id="reloadCaptcha">Reload</button>
                                    </div>
                                    <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror" placeholder="Masukkan captcha">
                                    @error('captcha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endif

                            <input type="hidden" name="g-recaptcha-response" id="recaptcha_token">

                            <!-- Tombol Lupa Password -->
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ route('forgot-password.index') }}" class="text-decoration-none text-primary">Lupa Password?</a>
                            </div>

                            <!-- Tombol -->
                            <x-button
                                type="submit"
                                id="loginButton"
                                theme_color="{{ $setting->theme_color }}"
                                class="w-100"
                                component_type="loading"
                            >
                                LOGIN
                            </x-button>

                            <small class="text-muted d-block text-center mt-3">
                                Untuk melakukan pengajuan audiensi disarankan untuk daftar akun <a href="{{ route('register.index') }}" class="text-decoration-none text-primary">Daftar di sini</a>
                            </small>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const form = document.getElementById('loginForm');
            if(!form) return;
            form.addEventListener('submit', function(e){
                const siteKey = '{{ config('services.recaptcha.site_key') }}';
                if(window.grecaptcha && grecaptcha.execute){
                    e.preventDefault();
                    grecaptcha.ready(function() {
                        grecaptcha.execute(siteKey, {action: 'login'}).then(function(token) {
                            document.getElementById('recaptcha_token').value = token;
                            form.submit();
                        }).catch(function(){
                            form.submit(); // fallback submit if execute error
                        });
                    });
                }
            });

            const reloadBtn = document.getElementById('reloadCaptcha');
            if(reloadBtn){
                reloadBtn.addEventListener('click', function(){
                    fetch('{{ route('captcha.reload') }}')
                        .then(r=>r.json())
                        .then(d=>{
                            const img = document.getElementById('captchaImage');
                            img.src = d.captcha + '&t=' + Date.now();
                        })
                        .catch(()=>{
                            const img = document.getElementById('captchaImage');
                            img.src = '{{ captcha_src('default') }}' + '?' + Math.random();
                        });
                });
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom --}}
    <script src="{{ asset('js/visibility-password.js') }}"></script>
</body>

</html>