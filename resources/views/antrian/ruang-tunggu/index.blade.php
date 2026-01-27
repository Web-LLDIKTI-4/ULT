<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $setting->instansi }}">
    <meta name="author" content="{{ $setting->instansi }}">

    {{-- Title --}}
    <title>Ruang Tunggu - {{ $setting->app_name }}</title>

    {{-- Favicon icon --}}
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->favicon, 'images', 'images/default/favicon.ico') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: {{ $setting->theme_color }};
            --primary-dark: {{ darken_color($setting->theme_color, 15) }};
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-white: #ffffff;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--primary-color);
            min-height: 100vh;
            padding: 0;
            position: relative;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ safe_image_url($setting->background_image, "images", "/images/default/bg-image.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            filter: blur(10px);
            z-index: -2;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: {{ $setting->theme_color }}cc;
            z-index: -1;
        }

        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 1.5rem;
        }

        /* Header */
        .header-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 1.5rem 2rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-icon {
            width: 56px;
            height: 56px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
        }

        .header-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .header-title p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .clock-box {
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-align: center;
            min-width: 200px;
        }

        .clock-time {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .clock-date {
            font-size: 0.75rem;
            opacity: 0.9;
            margin-top: 0.25rem;
        }

        .live-indicator {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow);
        }

        .live-indicator.offline {
            background: #dc3545;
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

        .btn-fullscreen {
            width: 48px;
            height: 48px;
            background: var(--bg-light);
            border: none;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--text-muted);
        }

        .btn-fullscreen:hover {
            background: var(--border-color);
            color: var(--text-dark);
        }

        .btn-fullscreen i {
            font-size: 20px;
        }

        /* Content */
        .content-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow);
            flex: 1;
            overflow: auto;
            margin-bottom: 1.5rem;
        }

        .content-section::-webkit-scrollbar {
            width: 8px;
        }

        .content-section::-webkit-scrollbar-track {
            background: var(--bg-light);
            border-radius: 4px;
        }

        .content-section::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        .content-section::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* Footer */
        .footer-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 1.5rem 2rem;
            box-shadow: var(--shadow);
            text-align: center;
            margin-top: auto;
        }

        .footer-section p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .footer-section strong {
            color: var(--text-dark);
        }

        .loket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        /* Force maximum 2 columns */
        @media (min-width: 1201px) {
            .loket-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .loket-card {
            background: var(--bg-light);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            background-color: #fad2d2;
            border-color: #f5c2c7;
        }

        /* .loket-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        } */

        .loket-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .loket-card.active {
            border-color: var(--primary-color);
            background: var(--bg-white);
        }

        .loket-card.serving {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: var(--shadow); }
            50% { box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15); }
            100% { box-shadow: var(--shadow); }
        }

        .loket-name {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .queue-number {
            font-size: 4rem;
            font-weight: 700;
            margin: 1rem 0;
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
        }

        @keyframes numberPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .status-badge {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 1rem;
        }

        .status-serving {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .status-waiting {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .status-finished {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
        }

        .status-inactive {
            background: red;
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }

            .header-section {
                padding: 1rem;
                flex-direction: column;
                text-align: center;
            }

            .header-left {
                flex-direction: column;
            }

            .header-icon {
                width: 48px;
                height: 48px;
                font-size: 24px;
            }

            .header-title {
                text-align: center;
            }

            .header-title h1 {
                font-size: 1.125rem;
            }

            .header-right {
                flex-wrap: wrap;
                justify-content: center;
            }

            .clock-box {
                min-width: 160px;
                padding: 0.5rem 1rem;
            }

            .clock-time {
                font-size: 1rem;
            }

            .content-section {
                padding: 1rem;
                margin-bottom: 1rem;
            }

            .loket-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .loket-card {
                padding: 1.5rem;
            }

            .queue-number {
                font-size: 2.5rem;
            }

            .queue-number.empty {
                font-size: 1.25rem;
            }

            .footer-section {
                padding: 1rem 1.5rem;
            }

            .footer-section p {
                font-size: 0.8rem;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 769px) and (max-width: 1200px) {
            .loket-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Print styles */
        @media print {
            .header-section,
            .footer-section,
            .live-indicator {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        {{-- Header --}}
        <div class="header-section">
            <div class="header-left">
                <div class="header-icon">
                    <i class="ti ti-users"></i>
                </div>
                <div class="header-title">
                    <h1>Monitor Antrian</h1>
                    <p>Unit Layanan Terpadu {{ $setting->instansi_singkatan }}</p>
                </div>
            </div>
            <div class="header-right">
                <div class="live-indicator {{ collect($lokets)->contains(fn($loket) => $loket->is_active == 1 || $loket->is_active === true) ? '' : 'offline' }}">
                    <div class="live-dot"></div>
                    <span>{{ collect($lokets)->contains(fn($loket) => $loket->is_active == 1 || $loket->is_active === true) ? 'LIVE' : 'OFFLINE' }}</span>
                </div>
                <div class="clock-box">
                    <div class="clock-time" id="clock">--:--:--</div>
                    <div class="clock-date" id="date">-- --- ----</div>
                </div>
                <button id="fullscreenBtn" class="btn-fullscreen" title="Toggle Fullscreen (F11)">
                    <i class="ti ti-maximize" id="fullscreenIcon"></i>
                </button>
            </div>
        </div>

        {{-- Content --}}
        <div class="content-section">
            <div class="loket-grid">
                @if(isset($lokets) && count($lokets) > 0)
                    @foreach($lokets as $loket)
                        <div class="loket-card {{ $loket->is_active ? 'active' : '' }} {{ $loket->servingQueue ? 'serving' : '' }}">
                            <h3 class="loket-name">{{ $loket->name }}</h3>
                            
                            <div class="queue-number {{ $loket->servingQueue ? 'serving' : ($loket->is_active ? 'waiting' : 'empty') }}">
                                {{ $loket->servingQueue ? $loket->servingQueue->number : ($loket->waitingQueue ? $loket->waitingQueue->number : 'Loket Sedang Tidak Aktif') }}
                            </div>
                            
                            @if($loket->is_active)
                                @if($loket->servingQueue)
                                    <span class="status-badge status-serving">
                                        <i class="ti ti-user-check"></i>
                                        Sedang Melayani
                                    </span>
                                @else
                                    <span class="status-badge status-idle">
                                        <i class="ti ti-clock"></i>
                                        Menunggu Antrian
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

        {{-- Footer --}}
        <div class="footer-section">
            <p><strong>{{ $setting->instansi }}</strong> - {{ $setting->instansi_singkatan }}</p>
            <p>© {{ date('Y') }} Sistem Antrian. All rights reserved.</p>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date').textContent = now.toLocaleDateString('id-ID', options);
        }

        updateClock();
        setInterval(updateClock, 1000);

        // Fullscreen Toggle
        document.getElementById('fullscreenBtn').addEventListener('click', function() {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                document.documentElement.requestFullscreen();
            }
        });

        document.addEventListener('fullscreenchange', function() {
            const icon = document.getElementById('fullscreenIcon');
            if (document.fullscreenElement) {
                icon.classList.replace('ti-maximize', 'ti-minimize');
            } else {
                icon.classList.replace('ti-minimize', 'ti-maximize');
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F11') {
                e.preventDefault();
                document.getElementById('fullscreenBtn').click();
            }
        });

        // Update Live Indicator
        function updateLiveIndicator(lokets) {
            const liveIndicator = document.querySelector('.live-indicator');
            const liveText = liveIndicator.querySelector('span');
            
            if (!lokets || lokets.length === 0) {
                liveIndicator.classList.add('offline');
                if (liveText) liveText.textContent = 'OFFLINE';
                return;
            }
            
            // Cek apakah ada loket yang aktif (is_active bisa bernilai 1, true, atau '1')
            const hasActiveLoket = lokets.some(loket => loket.is_active === true || loket.is_active === 1 || loket.is_active === '1');
            
            if (hasActiveLoket) {
                liveIndicator.classList.remove('offline');
                if (liveText) liveText.textContent = 'LIVE';
            } else {
                liveIndicator.classList.add('offline');
                if (liveText) liveText.textContent = 'OFFLINE';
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
                                ${loket.is_active ? (loket.servingQueue ? loket.servingQueue.number : (loket.waitingQueue ? loket.waitingQueue.number : 'Tidak Ada Antrian')) : 'Loket Sedang Tidak Aktif'}
                            </div>
                            ${loket.is_active ? (loket.servingQueue ?
                                `<span class="status-badge status-serving"><i class="ti ti-user-check"></i> Sedang Melayani</span>` :
                                `<span class="status-badge status-waiting"><i class="ti ti-clock"></i> Menunggu Antrian</span>`)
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
        
        // Update data setiap 10 detik (10000 ms)
        setInterval(updateLoketGrid, 10000);
        
        // Panggil sekali saat halaman dimuat
        updateLoketGrid();
    </script>
</body>

</html>
