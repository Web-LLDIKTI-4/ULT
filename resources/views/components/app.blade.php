<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->app_name }}">
    <meta name="author" content="{{ config('app.author') }}">

    {{-- Title --}}
    <title>{{ $title }} - {{ $setting->app_name }}</title>

    {{-- Favicon icon --}}
    <link rel="shortcut icon" href="{{ safe_image_url($setting->favicon, 'images', '/images/default/favicon.ico') }}" type="image/x-icon">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Font Awesome CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.33.0/dist/tabler-icons.min.css" />
    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    {{-- jquery scrollbar CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/jquery.scrollbar@0.2.11/jquery.scrollbar.min.css" rel="stylesheet">
    {{-- Flatpickr CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- Template CSS --}}
    <link rel="stylesheet" href="{{ asset('css/template/kaiadmin.min.css') }}">
    {{-- Custom Style CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

    {{-- Dynamic Theme Color Override --}}
    <style>
        :root {
            --modern-primary: {{ $setting->theme_color }};
            --modern-primary-dark: {{ $setting->theme_color }};
            --modern-gradient-start: {{ $setting->theme_color }};
            --modern-gradient-end: {{ $setting->theme_color }};
        }
    </style>

    {{-- Date Range Picker --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- jQuery Core --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- DataTables (Bootstrap 5) + Responsive (no jQuery in bundle to avoid duplication) --}}
    {{-- <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.5/r-3.0.7/datatables.min.css" rel="stylesheet" integrity="sha384-rUWwIqRYahLK5LS9hRqkWRjiLXzD6uGvygB3GL9mkJUbZLiaQ/LjwJSIPdRvRxMg" crossorigin="anonymous"> --}}
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.5/r-3.0.7/datatables.min.js" integrity="sha384-UQIXFOPIlry1+SlGXOX6V7EcyD/PJvmB0PRI1N+ngQe/ElyfwztODOSe915lGjwl" crossorigin="anonymous"></script>


    @vite(['resources/js/app.js'])
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        <x-sidebar theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}" />

        {{-- Main --}}
        <div class="main-panel">
            {{-- Main Header --}}
            <div class="main-header">
                {{-- Main Hedaer Logo --}}
                <div class="main-header-logo">
                    {{-- Logo Header --}}
                    <x-logo-header logo="{{ $setting->logo }}" />
                </div>

                {{-- Navbar Header --}}
                <x-navbar-header theme_color="{{ $setting->theme_color }}" />
            </div>

            {{-- Main Content --}}
            <div class="container">
                <div class="page-inner">
                    {{-- Page Title --}}
                    @if (!request()->routeIs('dashboard.*') && !request()->routeIs('profile.*') && !request()->routeIs('settings.*') && !request()->routeIs('change-password.*'))
                        <div class="card card-body" style="background-color: {{ $setting->theme_color }}">
                            <div class="row align-items-center">
                                <div class="col-12">
                                    <div class="d-sm-flex align-items-center justify-space-between">
                                        {{-- Title --}}
                                        <h4 class="d-flex align-items-center mb-2 mb-sm-0 card-title" style="color: #ffffff">
                                            {{ $title }}
                                        </h4>
                                        {{-- Breadcrumbs --}}
                                        <nav style="--bs-breadcrumb-divider: '';" aria-label="breadcrumb" class="ms-auto">
                                            <ol class="breadcrumb mb-0">
                                                <li class="breadcrumb-item d-flex align-items-center">
                                                    <a class="text-muted text-decoration-none d-flex">
                                                        <i class="ti ti-home fs-5" style="color: #ffffff"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item ps-1 text-white">
                                                    <i class="ti ti-chevron-right align-middle op-7"></i>
                                                </li>
                                                <li class="breadcrumb-item ps-0" aria-current="page">
                                                    <span class="badge fw-medium bg-light" style="color: {{ $setting->theme_color }};">
                                                        {{ $title }}
                                                    </span>
                                                </li>
                                                @isset($breadcrumb)
                                                <li class="breadcrumb-item ps-0 text-white">
                                                    <i class="ti ti-chevron-right align-middle op-7"></i>
                                                </li>
                                                <li class="breadcrumb-item ps-0" aria-current="page">
                                                    <span class="badge fw-medium bg-light" style="color: {{ $setting->theme_color }};">
                                                        {{ $breadcrumb }}
                                                    </span>
                                                </li>
                                                @endisset
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Content --}}
                    {{ $slot }}
                </div>
            </div>

            {{-- Footer --}}
            <footer class="footer border-0">
                <div class="container-fluid">
                    {{-- link --}}

                    {{-- copyright --}}
                    <div class="copyright ms-auto">
                        Copyrights &copy; {{ date('Y') }} - <a href="#" class="fw-semibold" style="color: {{ $setting->theme_color }};">{{ $setting->app_name_singkatan }}, {{ $setting->instansi_singkatan }}</a>.
                    </div>
                </div>
            </footer>
        </div>

        {{-- Modal logout --}}
        <x-modal
            id="modalLogout"
            title="Konfirmasi Keluar"
            action="{{ route('logout') }}"
            method="POST"
            confirmButtonText="Ya, Keluar"
        >
            <div class="mb-2">
                Apakah Anda yakin ingin logout dari aplikasi?
            </div>
        </x-modal>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-password-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.closest('.input-group').querySelector('.toggle-password');
                    const icon = this.querySelector('i');

                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';

                    icon.classList.toggle('ti-eye');
                    icon.classList.toggle('ti-eye-off');
                });
            });
        });
    </script>

    {{-- jQuery Scrollbar --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery.scrollbar@0.2.11/jquery.scrollbar.min.js"></script>
    {{-- Flatpickr JS --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
    {{-- Select2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- Tabler UI --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    {{-- FullCalendar --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js"></script>
    {{-- Template JS --}}
    <script src="{{ asset('js/template/kaiadmin.min.js') }}"></script>
    {{-- DayJS --}}
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script>
        dayjs.extend(window.dayjs_plugin_relativeTime);
    </script>
    
    {{-- Custom Scripts --}}
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/image-preview.js') }}"></script>

    @stack('scripts')
</body>
</html>
