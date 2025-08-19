<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $setting->app_name . ' - ' . $setting->instansi }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>
<style>
    a {
        text-decoration: none;
        font-size: 12pt;
        font-weight: semibold;
    }
    .custom-underline {
        position: relative;
        color: #6c757d;
        transition: color 0.3s ease;
    }
    
    .custom-underline:hover {
        color: {{ $setting->theme_color }};
    }

    .custom-underline:hover span {
        width: 100% !important;

    }
    
    .custom-hover {
        transition: all 0.3s ease-in-out;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .custom-hover:hover {
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        scale: 1.05;
    }
</style>
<body>
    <header class="bg-white w-100 shadow-sm py-3 px-4 px-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Logo" class="img-fluid mb-2 mb-md-0" style="max-width: 50px; width: 100%; height: 100%;" />
            <!-- Hamburger button for mobile -->
            <button class="d-md-none btn border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Toggle navigation">
                <i class="ti ti-menu-2" style="font-size: 1.5rem;"></i>
            </button>
            <!-- Desktop Navigation menu -->
            <nav class="d-none d-md-flex flex-row gap-5 align-items-center w-auto">
                <a href="/#home" class="custom-underline position-relative" style="padding-bottom: 4px;">
                    Beranda
                    <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
                </a>
                <a href="/#statistics" class="custom-underline position-relative" style="padding-bottom: 4px;">
                    Grafik Statistik Pengaduan
                    <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
                </a>
                <x-button
                    type="button"
                    class="btn-custom p-3"
                    theme_color="{{ $setting->theme_color }}"
                    onclick="location.href='{{ route('login') }}'"
                >
                    <i class="ti ti-user"></i> Masuk ke Dashboard
                </x-button>
            </nav>
        </div>
    </header>

    <!-- Mobile Sidebar Menu -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileSidebarLabel">{{ $setting->app_name }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-3">
            <a href="/#home" class="custom-underline position-relative" style="padding-bottom: 4px;">
                Beranda
                <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
            </a>
            <a href="/#statistics" class="custom-underline position-relative" style="padding-bottom: 4px;">
                Grafik Statistik Pengaduan
                <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
            </a>
            <x-button
                type="button"
                class="btn-custom p-3 w-full"
                theme_color="{{ $setting->theme_color }}"
                onclick="location.href='{{ route('login') }}'"
            >
                <i class="ti ti-user"></i> Masuk ke Dashboard
            </x-button>
        </div>
    </div>

    <main class="d-flex flex-column align-items-center justify-content-center p-5">
        <section class="card rounded p-3 mx-auto" id="panduan-detail" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <a href="{{ route('index') }}">
                <i class="ti ti-arrow-left"></i>
                Kembali
            </a>
            <hr />
            <h3>{{ $panduan->judul }}</h3>
            <div class="mt-3">{!! format_text($panduan->deskripsi) !!}</div>
        </section>
    </main>

    <div class="container-fluid bg-light">
        <div class="row p-5">
            <div class="col-12 col-md-6 mb-4 mb-md-0">
                <h2>Fitur Utama</h2>
                <ul class="list-unstyled">
                    <li><i class="ti ti-check"></i> Pengajuan Audiensi Mudah</li>
                    <li><i class="ti ti-check"></i> Statistik Pengaduan</li>
                </ul>
            </div>
            <div class="col-12 col-md-6">
                <h2>Hubungi Kami</h2>
                <p>Jika Anda memiliki pertanyaan atau butuh bantuan, silakan hubungi kami di:</p>
                <ul class="list-unstyled">
                    <li><i class="ti ti-phone"></i> +62 123 4567 890</li>
                    <li><i class="ti ti-mail"></i> info@example.com</li>
                    <li><i class="ti ti-brand-instagram"></i> layananterpadu69</li>
                </ul>
            </div>
        </div>
    </div>
</body>

    {{-- Tabler UI --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
        duration: 1000, // lama animasi (ms)
        once: true,     // hanya sekali animasi, tidak berulang
        });
    </script>
</html>