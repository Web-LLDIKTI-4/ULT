<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->instansi }}">
    <meta name="author" content="{{ $setting->instansi }}">

    {{-- Title --}}
    <title>Cetak Antrian - {{ $setting->instansi }}</title>

    {{-- Favicon icon --}}
    @php
        $faviconPath = safe_image_url($setting->favicon, 'images', 'images/default/favicon.ico');
    @endphp
    <link rel="shortcut icon" href="{{ $faviconPath }}" type="image/x-icon">
    {{-- Custom Style CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    {{-- Font --}}
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    {{-- Dynamic Theme CSS Variables --}}
    <style>
        :root {
            --primary-color: {{ $setting->theme_color }};
            --primary-dark: {{ darken_color($setting->theme_color, 15) }};
            --auth-primary-color: {{ $setting->theme_color }};
        }

        .bg-pattern {
            background-image: url('{{ safe_image_url($setting->background_image, "images", "/images/default/bg-image.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
        }

        .fullscreen-container {
            width: 100vw;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .print-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 60px;
            min-width: 500px;
            max-width: 800px;
            width: 90%;
            text-align: center;
            position: relative;
            border: 3px solid var(--primary-color);
        }

        .fullscreen-btn {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 1000;
            background: var(--primary-color);
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .fullscreen-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .print-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .print-button {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 15px;
            padding: 20px 50px;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .print-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .print-button:active {
            transform: translateY(-1px);
        }

        .print-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .print-card {
                padding: 40px 30px;
                min-width: auto;
                width: 95%;
                margin: 20px;
            }
            
            .print-title {
                font-size: 2.5rem;
                margin-bottom: 30px;
            }
            
            .print-button {
                padding: 15px 40px;
                font-size: 1.3rem;
            }
            
            .fullscreen-btn {
                top: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
        }

        /* Fullscreen mode adjustments */
        .fullscreen-mode {
            background: var(--primary-color);
        }

        .fullscreen-mode .print-card {
            border-color: white;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body class="bg-pattern">
    <x-alert />
    <div class="fullscreen-container" id="fullscreen">
        <button type="button" id="fullscreenButton" class="fullscreen-btn" title="Fullscreen">
            <i class="ti ti-maximize"></i>
        </button>
        
        <div class="print-card">
            <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" class="mb-5" style="width: 200px; height: auto;" />

            <form action="{{ route('antrian.print.struk') }}" method="POST" id="cetakForm">
                @csrf
                @method('POST')
                <button type="submit" id="cetakButton" class="print-button">
                    <i class="ti ti-printer me-2"></i>
                    Cetak Nomor Antrian
                </button>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fullscreenButton = document.getElementById('fullscreenButton');
            const fullscreenElement = document.getElementById('fullscreen');
            const cetakForm = document.getElementById('cetakForm');
            const cetakButton = document.getElementById('cetakButton');

            // Fullscreen functionality
            fullscreenButton.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().then(() => {
                        fullscreenButton.innerHTML = '<i class="ti ti-minimize"></i>';
                        document.body.classList.add('fullscreen-mode');
                    }).catch(err => {
                        console.log('Error attempting to enable fullscreen:', err);
                    });
                } else {
                    document.exitFullscreen().then(() => {
                        fullscreenButton.innerHTML = '<i class="ti ti-maximize"></i>';
                        document.body.classList.remove('fullscreen-mode');
                    }).catch(err => {
                        console.log('Error attempting to exit fullscreen:', err);
                    });
                }
            });

            // Listen for fullscreen changes (ESC key, etc.)
            document.addEventListener('fullscreenchange', function() {
                if (!document.fullscreenElement) {
                    fullscreenButton.innerHTML = '<i class="ti ti-maximize"></i>';
                    document.body.classList.remove('fullscreen-mode');
                }
            });

            // Print form handling
            cetakForm.addEventListener('submit', function (e) {
                e.preventDefault();
                
                console.log('🖨️ Starting print request...');
                
                // Show loading state
                cetakButton.disabled = true;
                cetakButton.innerHTML = '<i class="ti ti-loader-2 me-2"></i>Memproses...';
                
                const formData = new FormData(cetakForm);
                const csrfToken = document.querySelector('input[name="_token"]').value;
                
                console.log('📝 Form action:', cetakForm.action);
                console.log('🔑 CSRF Token:', csrfToken);
                
                fetch(cetakForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                })
                .then(response => {
                    console.log('📡 Response status:', response.status);
                    console.log('📡 Response OK:', response.ok);
                    
                    // Clone response untuk bisa dibaca 2x
                    return response.clone().json().catch(() => {
                        // Jika bukan JSON, log raw response
                        return response.text().then(text => {
                            console.error('❌ Non-JSON response:', text.substring(0, 500));
                            throw new Error('Server tidak mengembalikan JSON. Status: ' + response.status);
                        });
                    });
                })
                .then(data => {
                    console.log('✅ Response data:', data);
                    
                    if (data.status === 'success') {
                        // Success feedback
                        cetakButton.innerHTML = '<i class="ti ti-check me-2"></i>Berhasil! ' + data.queue_number;
                        cetakButton.style.background = '#28a745';
                        
                        console.log('✅ Print success:', data.queue_number);
                        
                        // Reset after 2 seconds
                        setTimeout(() => {
                            cetakButton.innerHTML = '<i class="ti ti-printer me-2"></i>Cetak Nomor Antrian';
                            cetakButton.style.background = '';
                            cetakButton.disabled = false;
                        }, 2000);
                    } else {
                        // Error dari server
                        console.error('❌ Server error:', data.message);
                        throw new Error(data.message || 'Gagal mencetak struk');
                    }
                })
                .catch(error => {
                    console.error('❌ Fetch error:', error);
                    
                    // Error feedback dengan detail
                    let errorMsg = error.message || 'Network error';
                    cetakButton.innerHTML = '<i class="ti ti-x me-2"></i>' + errorMsg.substring(0, 50);
                    cetakButton.style.background = '#dc3545';
                    cetakButton.style.fontSize = '1.2rem'; // Smaller font for long error
                    
                    // Reset after 3 seconds
                    setTimeout(() => {
                        cetakButton.innerHTML = '<i class="ti ti-printer me-2"></i>Cetak Nomor Antrian';
                        cetakButton.style.background = '';
                        cetakButton.style.fontSize = '';
                        cetakButton.disabled = false;
                    }, 3000);
                });
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // F11 for fullscreen
                if (e.key === 'F11') {
                    e.preventDefault();
                    fullscreenButton.click();
                }
                
                // Space or Enter for print
                if (e.code === 'Space' || e.code === 'Enter') {
                    if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'INPUT') {
                        e.preventDefault();
                        cetakButton.click();
                    }
                }
            });
        });
    </script>
</body>

</html>