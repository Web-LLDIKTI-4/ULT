<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->instansi }}">
    <meta name="author" content="{{ $setting->instansi }}">

    {{-- Title --}}
    <title>Ruang Tunggu - {{ $setting->instansi }}</title>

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
            padding: 20px;
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
        }

        .display-container {
            width: 100%;
            min-height: 100vh;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .display-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid var(--primary-color);
        }

        .display-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .display-subtitle {
            font-size: 1.5rem;
            color: #6c757d;
            font-weight: 500;
        }

        .loket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            max-width: 1200px;
            margin: 40px auto 0;
            gap: 30px;
        }

        /* Force maximum 2 columns */
        @media (min-width: 1201px) {
            .loket-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .loket-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .loket-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        }

        .loket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        }

        .loket-card.active {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #fff 0%, rgba(var(--primary-color), 0.05) 100%);
        }

        .loket-card.serving {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); }
            50% { box-shadow: 0 25px 60px rgba(var(--primary-color), 0.3); }
            100% { box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); }
        }

        .loket-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .queue-number {
            font-size: 4rem;
            font-weight: 900;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            line-height: 1;
        }

        .queue-number.serving {
            color: #28a745;
            animation: numberPulse 1.5s infinite;
        }

        .queue-number.waiting {
            color: #ffc107;
        }

        .queue-number.finished {
            color: #6c757d;
        }

        .queue-number.empty {
            color: #dc3545;
            font-size: 2.5rem;
        }

        @keyframes numberPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .status-badge {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 15px;
        }

        .status-serving {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .status-waiting {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.3);
        }

        .status-finished {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.3);
        }

        .status-inactive {
            background: linear-gradient(135deg, #b81717, #96131c);
            color: white;
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
        }

        .action-buttons {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .action-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-call {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .btn-call:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .btn-finish {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
        }

        .btn-finish:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 123, 255, 0.4);
            color: white;
        }

        /* Real-time update indicator */
        .live-indicator {
            position: fixed;
            top: 30px;
            right: 30px;
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1000;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease;
        }

        .live-indicator.offline {
            background: #dc3545;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: livePulse 1.5s infinite;
        }

        .live-indicator.offline .live-dot {
            animation: none;
            opacity: 0.6;
        }

        @keyframes livePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* Fullscreen button */
        .fullscreen-btn {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 24px;
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .fullscreen-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        /* Fullscreen mode styles */
        .fullscreen-mode {
            padding: 0;
        }

        .fullscreen-mode .display-container {
            border-radius: 0;
            min-height: 100vh;
            height: 100vh;
            overflow-y: auto;
        }

        .fullscreen-mode body {
            padding: 0;
        }

        .fullscreen-mode .fullscreen-btn {
            top: 20px;
            left: 20px;
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .fullscreen-mode .live-indicator {
            top: 20px;
            right: 20px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .display-container {
                padding: 20px;
            }
            
            .display-title {
                font-size: 2.5rem;
            }
            
            .loket-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 20px auto 0;
                max-width: none;
            }
            
            .loket-card {
                padding: 30px 20px;
            }
            
            .queue-number {
                font-size: 3rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .live-indicator {
                top: 15px;
                right: 15px;
                font-size: 0.8rem;
                padding: 8px 15px;
            }

            .fullscreen-btn {
                top: 15px;
                left: 15px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .fullscreen-mode .fullscreen-btn {
                top: 10px;
                left: 10px;
                width: 45px;
                height: 45px;
                font-size: 18px;
            }

            .fullscreen-mode .live-indicator {
                top: 10px;
                right: 10px;
                font-size: 0.7rem;
                padding: 6px 12px;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 769px) and (max-width: 1200px) {
            .loket-grid {
                grid-template-columns: repeat(2, 1fr);
                max-width: 900px;
            }
        }

        /* Print styles */
        @media print {
            .action-buttons,
            .live-indicator {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-pattern">
    <!-- Fullscreen button -->
    <button id="fullscreenBtn" class="fullscreen-btn" title="Toggle Fullscreen (F11)">
        <i class="ti ti-maximize"></i>
    </button>

    <!-- Live indicator -->
    <div class="live-indicator {{ collect($lokets)->contains(fn($loket) => $loket->is_active == 1 || $loket->is_active === true) ? '' : 'offline' }}">
        <div class="live-dot"></div>
        {{ collect($lokets)->contains(fn($loket) => $loket->is_active == 1 || $loket->is_active === true) ? 'LIVE' : 'OFFLINE' }}
    </div>

    <div class="display-container">
        <!-- Header -->
        <div class="display-header">
            <h1 class="display-title">Monitor Antrian</h1>
            <p class="display-subtitle">{{ $setting->instansi }}</p>
        </div>

        <!-- Loket Grid -->
        <div class="loket-grid">
            @if(isset($lokets) && count($lokets) > 0)
                @foreach($lokets as $loket)
                    <div class="loket-card {{ $loket->is_active ? 'active' : '' }} {{ $loket->servingQueue ? 'serving' : '' }}">
                        <h3 class="loket-name">{{ $loket->name }}</h3>
                        
                        <div class="queue-number {{ $loket->servingQueue ? 'serving' : ($loket->is_active ? 'waiting' : 'empty') }}">
                            {{ $loket->servingQueue ? $loket->servingQueue->number : ($loket->waitingQueue ? $loket->waitingQueue->number : 'Tidak Ada Antrian') }}
                        </div>
                        
                        @if($loket->is_active)
                            @if($loket->servingQueue)
                                <span class="status-badge status-serving">
                                    <i class="ti ti-user-check"></i>
                                    Sedang Melayani
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <i class="ti ti-clock"></i>
                                    Tidak Sedang Melayani
                                </span>
                            @endif
                        @else
                            <span class="status-badge status-inactive">
                                <i class="ti ti-x"></i>
                                Tidak Aktif
                            </span>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="alert alert-danger text-center">
                        <i class="ti ti-alert-triangle"></i>
                        Tidak Ada Loket Yang Tersedia
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Auto refresh script -->
    <script>
        // Fullscreen functionality
        document.addEventListener('DOMContentLoaded', function() {
            const fullscreenBtn = document.getElementById('fullscreenBtn');
            const body = document.body;
            let isFullscreen = false;

            // Fullscreen toggle function
            function toggleFullscreen() {
                if (!isFullscreen) {
                    // Enter fullscreen
                    if (document.documentElement.requestFullscreen) {
                        document.documentElement.requestFullscreen();
                    } else if (document.documentElement.webkitRequestFullscreen) {
                        document.documentElement.webkitRequestFullscreen();
                    } else if (document.documentElement.msRequestFullscreen) {
                        document.documentElement.msRequestFullscreen();
                    }
                } else {
                    // Exit fullscreen
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    } else if (document.msExitFullscreen) {
                        document.msExitFullscreen();
                    }
                }
            }

            // Update UI based on fullscreen state
            function updateFullscreenUI(isFullscreenMode) {
                isFullscreen = isFullscreenMode;
                if (isFullscreen) {
                    body.classList.add('fullscreen-mode');
                    fullscreenBtn.innerHTML = '<i class="ti ti-minimize"></i>';
                    fullscreenBtn.title = 'Exit Fullscreen (ESC)';
                } else {
                    body.classList.remove('fullscreen-mode');
                    fullscreenBtn.innerHTML = '<i class="ti ti-maximize"></i>';
                    fullscreenBtn.title = 'Toggle Fullscreen (F11)';
                }
            }

            // Event listeners for fullscreen changes
            document.addEventListener('fullscreenchange', function() {
                updateFullscreenUI(!!document.fullscreenElement);
            });

            document.addEventListener('webkitfullscreenchange', function() {
                updateFullscreenUI(!!document.webkitFullscreenElement);
            });

            document.addEventListener('msfullscreenchange', function() {
                updateFullscreenUI(!!document.msFullscreenElement);
            });

            // Button click handler
            fullscreenBtn.addEventListener('click', toggleFullscreen);

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // F11 key for fullscreen
                if (e.key === 'F11') {
                    e.preventDefault();
                    toggleFullscreen();
                }
                
                // ESC key to exit fullscreen
                if (e.key === 'Escape' && isFullscreen) {
                    toggleFullscreen();
                }
            });

            // Button interaction effects
            const buttons = document.querySelectorAll('.action-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            // Initialize fullscreen state on load
            updateFullscreenUI(!!document.fullscreenElement || !!document.webkitFullscreenElement || !!document.msFullscreenElement);
        });

            // Update Live Indicator
            function updateLiveIndicator(lokets) {
                const liveIndicator = document.querySelector('.live-indicator');
                const liveText = liveIndicator.querySelector('span:not(.live-dot)');
                
                if (!lokets || lokets.length === 0) {
                    liveIndicator.classList.add('offline');
                    if (liveText) liveText.textContent = 'OFFLINE';
                    else {
                        liveIndicator.innerHTML = '<div class="live-dot"></div>OFFLINE';
                    }
                    return;
                }
                
                // Cek apakah ada loket yang aktif (is_active bisa bernilai 1, true, atau '1')
                const hasActiveLoket = lokets.some(loket => loket.is_active === true || loket.is_active === 1 || loket.is_active === '1');
                
                if (hasActiveLoket) {
                    liveIndicator.classList.remove('offline');
                    if (liveText) liveText.textContent = 'LIVE';
                    else {
                        liveIndicator.innerHTML = '<div class="live-dot"></div>LIVE';
                    }
                } else {
                    liveIndicator.classList.add('offline');
                    if (liveText) liveText.textContent = 'OFFLINE';
                    else {
                        liveIndicator.innerHTML = '<div class="live-dot"></div>OFFLINE';
                    }
                }
            }

            // POLLING: Update Loket Grid setiap 1 menit tanpa refresh
            function updateLoketGrid() {
                fetch('{{ route("antrian.ruang-tunggu.getData") }}')
                    .then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                    .then(data => {
                        if (!data.lokets || data.lokets.length === 0) {
                            const grid = document.querySelector('.loket-grid');
                            if (grid) {
                                grid.innerHTML = `
                                    <div class="col-12">
                                        <div class="alert alert-danger text-center">
                                            <i class="ti ti-alert-triangle"></i>
                                            Tidak Ada Loket Yang Tersedia
                                        </div>
                                    </div>`;
                            }
                            updateLiveIndicator([]);
                            return;
                        }
                        
                        // Update live indicator
                        updateLiveIndicator(data.lokets);
                        
                        let html = '';
                        data.lokets.forEach(loket => {
                            html += `
                            <div class="loket-card ${loket.is_active ? 'active' : ''} ${loket.servingQueue ? 'serving' : ''}">
                                <h3 class="loket-name">${loket.name}</h3>
                                <div class="queue-number ${loket.servingQueue ? 'serving' : (loket.is_active ? 'waiting' : 'empty')}">
                                    ${loket.servingQueue ? loket.servingQueue.number : (loket.waitingQueue ? loket.waitingQueue.number : 'Tidak Ada Antrian')}
                                </div>
                                ${loket.is_active ? (loket.servingQueue ?
                                    `<span class="status-badge status-serving"><i class="ti ti-user-check"></i> Sedang Melayani</span>` :
                                    `<span class="status-badge status-inactive"><i class="ti ti-clock"></i> Tidak Sedang Melayani</span>`)
                                    : `<span class="status-badge status-inactive"><i class="ti ti-x"></i> Tidak Aktif</span>`}
                            </div>`;
                        });
                        const grid = document.querySelector('.loket-grid');
                        if (grid) grid.innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error updating loket grid:', error);
                        updateLiveIndicator([]);
                    });
            }
            
            // Update data setiap 1 menit (60000 ms)
            setInterval(updateLoketGrid, 60000);
            
            // Panggil sekali saat halaman dimuat
            updateLoketGrid();
    </script>
</body>

</html>
