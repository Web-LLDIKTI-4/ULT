<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->app_name ?? config('app.name') }}">
    <meta name="author" content="{{ $setting->app_name ?? config('app.name') }}">

    {{-- Title --}}
    <title>Reset Password</title>

    {{-- Favicon icon --}}
    <link rel="shortcut icon" href="{{ safe_image_url($setting->logo_small) }}" type="image/x-icon">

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
            overflow: hidden;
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
    </style>
</head>

<body class="login-background">
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <!-- Kolom Kanan - Form Login -->
        <div class="card shadow w-100 border-0" style="max-width: 400px; border-radius: 1rem;">
            <div class="card-body px-4 py-4">
                <!-- Judul -->
                <p class="text-center text-muted mb-4">
                    Silahkan masukkan password baru Anda.
                </p>

                <!-- Error Message -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Form -->
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="token" value="{{ $token ?? '' }}">
                    <input type="hidden" name="email" value="{{ request('email') }}">
                    <div class="form-floating mb-3 position-relative">
                        <input
                            type="password"
                            name="password"
                            class="form-control toggle-password @error('password') is-invalid @enderror"
                            placeholder="Password Baru"
                            id="form-password"
                            oninput="validatePassword()">
                        <label for="form-password"><i class="ti ti-lock"></i> <span class="ps-2">Password Baru</span></label>

                        {{-- Icon mata --}}
                        <span
                            class="position-absolute d-flex align-items-center justify-content-center toggle-password-btn"
                            style="top: 0; bottom: 0; right: 0.75rem; height: 100%; cursor: pointer; z-index: 10;"
                            onclick="togglePasswordVisibility()">
                            <i class="ti ti-eye" style="font-size: 1.3rem; color:rgb(142, 138, 138);"></i>
                        </span>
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
                    
                    <!-- Confirm Password -->
                    <div class="form-floating mb-3">
                        <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid @enderror" placeholder="Konfirmasi Password" id="confirmPassword" oninput="validateConfirmPassword()">
                        <label for="confirmPassword"><i class="ti ti-lock"></i> <span class="ps-2">Konfirmasi Password</span></label>
                        <div id="confirmPasswordFeedback" class="mt-1" style="font-size: 0.95rem;"></div>
                    </div>

                    <!-- Tombol -->
                    <x-button
                        type="submit"
                        class="btn-custom w-100"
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
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/visibility-password.js') }}"></script>

    {{-- Custom --}}
    <script src="{{ asset('js/validated-password.js') }}"></script>
</body>

</html>