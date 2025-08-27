@php
$setting = \App\Models\Settings::first();
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->app_name }}">
    <meta name="author" content="{{ $setting->app_name }}">

    {{-- Title --}}
    <title>Lupa Password</title>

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
        body {
            font-family: Nunito, sans-serif;
            font-size: 15px;
            background-color: '{{ $setting->theme_color ?? "#1572e8" }}';
            color: #29343d;
            padding: 10px 0px 10px 0px;
        }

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
                <p class="text-center text-muted mb-4">Silahkan masukkan email Anda untuk menerima link reset password.</p>

                <!-- Alert -->
                <x-alert />

                <!-- Form -->
                <form action="{{ route('forgot-password.email') }}" method="POST">
                    {{-- CSRF Token --}}
                    @csrf

                    <!-- Email -->
                    <div class="form-floating mb-3">
                        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}">
                        <label><i class="ti ti-mail"></i> <span class="ps-2">Email</span></label>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <x-button
                        type="submit"
                        class="btn-primary w-100"
                        id="forgotPasswordButton"
                        component_type="loading"
                    >
                        Kirim Link Reset Password
                    </x-button>
                </form>
                <!-- Link ke Halaman Login -->
                <div class="text-center mt-3"></div>
                    <a href="{{ route('login') }}" class="text-decoration-none text-muted text-primary">
                        <i class="ti ti-arrow-left"></i> Kembali ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/visibility-password.js') }}"></script>
</body>

</html>