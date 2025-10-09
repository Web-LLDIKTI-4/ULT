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
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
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
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Date Range Picker --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- jQuery Core --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- DataTables (Bootstrap 5) + Responsive (no jQuery in bundle to avoid duplication) --}}
    <link href="https://cdn.datatables.net/v/bs5/dt-2.3.4/r-3.0.3/datatables.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.datatables.net/v/bs5/dt-2.3.4/r-3.0.3/datatables.min.js" crossorigin="anonymous"></script>

    @vite(['resources/js/app.js'])
</head>

<style>
    /* DataTables Custom Styling */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0;
        margin: 0;
        border: none;
        background: none;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: none;
        border: none;
    }

    select + .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: 42px;
        outline: none;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
        padding-left: 15px;
        padding-right: 35px;
    }

    .select2-container .select2-selection--multiple .select2-selection__rendered {
        display: inline-block;
        overflow: hidden;
        padding-left: 15px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .select2-dropdown {
        border: 1px solid #e0e6eb;
        border-radius: 8px;
        z-index: 1056;
    }

    .select2-results__options {
        margin: 0 0 10px;
        padding: 0 16px;
    }

    .select2-results__option {
        color: #29343d !important;
    }

    .select2-search--dropdown {
        padding: 20px 16px 10px;
    }

    .select2-container--default .select2-selection--single {
        border: 1px solid #e0e6eb;
        border-radius: 8px;
    }

    .select2-container--default
        .select2-selection--single
        .select2-selection__rendered {
        color: #29343d;
        line-height: 41px;
    }

    .select2-container--default
        .select2-selection--single
        .select2-selection__arrow {
        height: 41px;
        right: 10px;
    }

    .select2-container--default .select2-selection--multiple {
        border-radius: 8px;
    }

    .select2-container--default
        .select2-selection--multiple
        .select2-selection__choice {
        border-radius: 8px;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        color: #29343d;
        border: 1px solid #e0e6eb;
        border-radius: 8px;
        padding: 13px;
        height: 40px;
        outline: none;
    }

    .select2-container--default
        .select2-search--dropdown
        .select2-search__field:focus {
        outline: none;
    }

    .select2-container--classic .select2-selection--single {
        border-radius: 8px;
    }

    .select2-container--classic
        .select2-selection--single
        .select2-selection__rendered {
        color: #29343d;
    }

    .select2-container--classic .select2-selection--multiple {
        border-radius: 8px;
    }

    .select2-container--classic
        .select2-selection--multiple
        .select2-selection__choice {
        border-radius: 8px;
    }

    .select2-container--default .select2-results__option--selected {
        background-color: #f4f7fb;
        border-radius: 6px;
        padding: 7px 13px;
    }

    .select2-container--default
        .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: {{ $setting->theme_color }};
        color: #ffffff !important;
        border-radius: 6px;
        padding: 7px 13px;
    }

    select.select2-hidden-accessible.is-invalid + .select2 .select2-selection {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(1.9em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

</style>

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
                        Copyrights &copy; {{ date('Y') }} - <a href="#" class="fw-semibold" style="color: {{ $setting->theme_color }};">{{ $setting->app_name }}, {{ $setting->instansi }}</a>.
                    </div>
                </div>
            </footer>
        </div>

        {{-- Modal logout --}}
        <x-modal-logout />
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
    <script src="{{ asset('js/validated-password.js') }}"></script>
    {{-- <script src="{{ asset('js/live-search.js') }}"></script> --}}

    @stack('scripts')
</body>
</html>
