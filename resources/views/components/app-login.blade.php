<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->instansi }}">
    <meta name="author" content="{{ $setting->nama_copyright }}">

    {{-- Title --}}
    <title>{{ $title }}</title>

    {{-- Favicon icon --}}
    @php
        $faviconPath = safe_image_url($setting->favicon, 'images', 'images/default/favicon.ico');
    @endphp
    <link rel="shortcut icon" href="{{ $faviconPath }}" type="image/x-icon">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    {{-- Font --}}
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    {{-- Font Awesome CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Page CSS --}}
    <link rel="stylesheet" href="{{ asset('css/page-auth.css') }}">

    {{-- Dynamic Theme CSS Variables --}}
    <style>
        :root {
            --primary-color: {{ $setting->theme_color }};
            --primary-dark: {{ darken_color($setting->theme_color, 15) }};
            --auth-primary-color: {{ $setting->theme_color }};
        }

        .bg-pattern {
            background-image: url('{{ safe_image_url($setting->background_image, "images", "/images/default/bg-image.jpg") }}');
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="left-section">
            <div class="bg-pattern"></div>
            <div class="left-content">
                <div class="logo-section">
                    <div class="logo-header">
                        <div class="logo">
                            <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}"
                                alt="Logo {{ $setting->app_name }}">
                        </div>
                    </div>
                    <h1 class="main-title">
                        Selamat Datang di {{ $setting->app_name }}
                    </h1>
                    <p class="subtitle">{{ $setting->instansi }}</p>
                    @php
                        $hasSocialMedia =
                            $setting->link_facebook ||
                            $setting->link_x ||
                            $setting->link_instagram ||
                            $setting->link_youtube ||
                            $setting->link_tiktok;
                    @endphp

                    @if ($hasSocialMedia)
                        <div class="social-links">
                            @if ($setting->link_facebook)
                                <a href="{{ $setting->link_facebook }}" target="_blank" class="social-icon facebook"
                                    title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif

                            @if ($setting->link_x)
                                <a href="{{ $setting->link_x }}" target="_blank" class="social-icon x"
                                    title="Twitter/X">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            @endif

                            @if ($setting->link_instagram)
                                <a href="{{ $setting->link_instagram }}" target="_blank"
                                    class="social-icon instagram" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif

                            @if ($setting->link_youtube)
                                <a href="{{ $setting->link_youtube }}" target="_blank" class="social-icon youtube"
                                    title="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif

                            @if ($setting->link_tiktok)
                                <a href="{{ $setting->link_tiktok }}" target="_blank" class="social-icon tiktok"
                                    title="TikTok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="login-form">
                <div class="login-header">
                    <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}"
                        alt="Logo {{ $setting->app_name }}" class="header-logo mb-3" style="width: 200px; height: auto;">
                    {{-- <h2 class="login-title">{{ $setting->app_name }}</h2> --}}
                    <p class="login-subtitle">{{ $text_header }}</p>
                </div>

                <!-- Alert -->
                <x-alert />
                {{-- @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {!! implode('<br>', $errors->all()) !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif --}}

                <!-- Form -->
                {{ $slot }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- reCAPTCHA v3 Script -->
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Element references (may be null on some pages)
            const loginPassword = document.getElementById('loginPassword');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const usernameInput = document.querySelector('input[name="username"]');
            const rememberCheckbox = document.getElementById('remember');
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');

            // === REMEMBER USERNAME (only on login) ===
            if (usernameInput && rememberCheckbox && loginForm) {
                function loadSavedUsername() {
                    const savedUsername = localStorage.getItem('remembered_username');
                    const wasRemembered = localStorage.getItem('remember_username') === 'true';
                    if (savedUsername && wasRemembered) {
                        usernameInput.value = savedUsername;
                        rememberCheckbox.checked = true;
                        setTimeout(() => { const p = document.getElementById('loginPassword'); if (p) p.focus(); }, 100);
                    }
                }
                function handleRememberUsername() {
                    if (rememberCheckbox.checked && usernameInput.value.trim()) {
                        localStorage.setItem('remembered_username', usernameInput.value.trim());
                        localStorage.setItem('remember_username', 'true');
                    } else {
                        localStorage.removeItem('remembered_username');
                        localStorage.removeItem('remember_username');
                    }
                }
                loginForm.addEventListener('submit', handleRememberUsername);
                rememberCheckbox.addEventListener('change', function() {
                    if (!this.checked) {
                        localStorage.removeItem('remembered_username');
                        localStorage.removeItem('remember_username');
                    }
                });
                loadSavedUsername();
            }

            // === PASSWORD TOGGLE (only on login) ===
            if (loginPassword && toggleBtn) {
                function toggleIconVisibility() {
                    toggleBtn.style.display = loginPassword.value.trim() !== '' ? 'block' : 'none';
                }
                toggleIconVisibility();
                loginPassword.addEventListener('input', toggleIconVisibility);
                toggleBtn.addEventListener('click', function() {
                    const icon = toggleBtn.querySelector('i');
                    const isPassword = loginPassword.type === 'password';
                    loginPassword.type = isPassword ? 'text' : 'password';
                    if (icon) { icon.classList.toggle('ti-eye'); icon.classList.toggle('ti-eye-off'); }
                });
            }

            // === reCAPTCHA v3 (supports login & register) ===
            function getRecaptchaTarget() {
                if (registerForm) return { input: document.getElementById('recaptcha_token_register'), action: 'register' };
                if (loginForm) return { input: document.getElementById('gRecaptchaToken'), action: 'login' };
                return { input: document.getElementById('gRecaptchaToken'), action: 'login' };
            }
            function generateRecaptchaToken() {
                if (!window.grecaptcha) return;
                const target = getRecaptchaTarget();
                grecaptcha.ready(function() {
                    grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: target.action })
                        .then(function(token) {
                            if (target.input) target.input.value = token;
                        });
                });
            }
            generateRecaptchaToken();
            setInterval(generateRecaptchaToken, 120000);

            // === CAPTCHA reload (login) ===
            const reloadCaptchaBtn = document.getElementById('reload-captcha');
            const captchaImg = document.getElementById('captcha-img');
            const anyCaptchaInput = document.querySelector('input[name="captcha"]');
            if (reloadCaptchaBtn && captchaImg) {
                reloadCaptchaBtn.addEventListener('click', function() {
                    fetch("{{ route('captcha.reload') }}")
                        .then(r => r.json())
                        .then(d => {
                            if (d.captcha) captchaImg.src = d.captcha + '&t=' + Date.now();
                            if (anyCaptchaInput) { anyCaptchaInput.value = ''; anyCaptchaInput.focus(); }
                        })
                        .catch(() => {
                            captchaImg.src = (captchaImg.src.split('?')[0]) + '?' + Date.now();
                            if (anyCaptchaInput) { anyCaptchaInput.value = ''; anyCaptchaInput.focus(); }
                        });
                });
            }

            // === CAPTCHA reload (register) ===
            const reloadCaptchaRegisterBtn = document.getElementById('reloadCaptchaRegister');
            const captchaImgRegister = document.getElementById('captchaImageRegister');
            if (reloadCaptchaRegisterBtn && captchaImgRegister) {
                reloadCaptchaRegisterBtn.addEventListener('click', function() {
                    fetch("{{ route('captcha.reload') }}")
                        .then(r => r.json())
                        .then(d => {
                            if (d.captcha) captchaImgRegister.src = d.captcha + '&t=' + Date.now();
                            if (anyCaptchaInput) { anyCaptchaInput.value = ''; anyCaptchaInput.focus(); }
                        })
                        .catch(() => {
                            captchaImgRegister.src = (captchaImgRegister.src.split('?')[0]) + '?' + Date.now();
                            if (anyCaptchaInput) { anyCaptchaInput.value = ''; anyCaptchaInput.focus(); }
                        });
                });
            }

            // Autofocus captcha input when visible (login or register)
            if (anyCaptchaInput && (document.querySelector('.captcha-row.show') || document.getElementById('captchaImageRegister'))) {
                anyCaptchaInput.value = '';
                setTimeout(function() { anyCaptchaInput.focus(); }, 100);
            }
        });
    </script>

    {{-- Custom --}}
    {{-- <script src="{{ asset('js/visibility-password.js') }}"></script> --}}
    <script src="{{ asset('js/validated-password.js') }}"></script>
</body>

</html>
