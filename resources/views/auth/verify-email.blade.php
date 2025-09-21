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
                <!-- Alert -->
                <x-alert />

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
                    <x-button id="resend-verification" type="submit" class="btn btn-primary d-block w-100" component_type="loading">
                        <i class="bi bi-envelope"></i> Kirim Ulang Link Verifikasi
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
</body>

</html>