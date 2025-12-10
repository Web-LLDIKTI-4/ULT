<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Jadwal Kegiatan Hari Ini - {{ $setting->app_name }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->favicon, 'images', 'images/default/favicon.ico') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- FullCalendar CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.css">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        /* ============================================
           CSS VARIABLES - Ubah warna di sini
           ============================================ */
        :root {
            /* Primary Colors - Gradient */
            --primary-color-1: {{ $setting->theme_color }};
            --primary-color-2: #764ba2;
            
            /* Text Colors */
            --text-dark: #1e293b;
            --text-medium: #64748b;
            --text-light: #94a3b8;
            --text-white: #ffffff;
            
            /* Background Colors */
            --bg-white: rgba(255, 255, 255, 0.98);
            --bg-light: #f8fafc;
            --bg-gray: #f1f5f9;
            --bg-gray-hover: #e2e8f0;
            
            /* Border Colors */
            --border-light: #f1f5f9;
            --border-medium: #e2e8f0;
            --border-dark: #cbd5e1;
            
            /* Status Colors */
            --color-primary: {{ $setting->theme_color }};
            --color-success: #10b981;
            --color-danger: #ef4444;
            --color-warning: #f59e0b;
            --color-info: #3b82f6;
            
            /* Shadow Colors */
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 4px 15px rgba(102, 126, 234, 0.4);
            --shadow-gradient: 0 4px 15px rgba(102, 126, 234, 0.3);
            
            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 15px;
            --radius-xl: 20px;
            
            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            
            /* Font Sizes */
            --font-xs: 0.75rem;
            --font-sm: 0.875rem;
            --font-md: 1rem;
            --font-lg: 1.25rem;
            --font-xl: 1.75rem;
            
            /* Transitions */
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%);
            min-height: 100vh;
            overflow: hidden;
        }

        .main-container {
            padding: var(--spacing-md);
            min-height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            animation: fadeIn var(--transition-slow) ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-card {
            background: var(--bg-white);
            border-radius: var(--radius-xl);
            padding: var(--spacing-md) var(--spacing-lg);
            margin-bottom: var(--spacing-md);
            box-shadow: var(--shadow-md);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .logo-container {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
        }

        .logo-container i {
            font-size: 32px;
            color: var(--text-white);
        }

        .header-title h1 {
            font-size: var(--font-xl);
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .header-title p {
            font-size: var(--font-sm);
            color: var(--text-medium);
            margin: 0;
            font-weight: 400;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .clock-display {
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%);
            color: var(--text-white);
            padding: 0.75rem var(--spacing-md);
            border-radius: var(--radius-md);
            font-size: var(--font-lg);
            font-weight: 600;
            box-shadow: var(--shadow-gradient);
            letter-spacing: 0.5px;
            min-width: 200px;
            text-align: center;
        }

        .clock-date {
            font-size: var(--font-xs);
            font-weight: 400;
            opacity: 0.9;
            margin-top: 2px;
        }

        .fullscreen-btn {
            background: var(--bg-gray);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-normal);
            color: var(--text-medium);
        }

        .fullscreen-btn:hover {
            background: var(--bg-gray-hover);
            transform: scale(1.05);
            color: var(--text-dark);
        }

        .fullscreen-btn i {
            font-size: 22px;
        }

        .content-card {
            background: var(--bg-white);
            border-radius: var(--radius-xl);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            height: calc(100vh - 180px);
            overflow: auto;
            animation: slideUp 0.7s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom Scrollbar */
        .content-card::-webkit-scrollbar {
            width: 8px;
        }

        .content-card::-webkit-scrollbar-track {
            background: var(--bg-gray);
            border-radius: 10px;
        }

        .content-card::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%);
            border-radius: 10px;
        }

        .content-card::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-color-2) 0%, var(--primary-color-1) 100%);
        }

        /* DataTable Styling */
        .dataTables_wrapper {
            padding: 0 !important;
        }

        table.dataTable thead th {
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%);
            color: var(--text-white);
            font-weight: 600;
            border: none;
            padding: var(--spacing-sm);
            font-size: var(--font-sm);
            letter-spacing: 0.3px;
        }

        table.dataTable tbody tr {
            transition: all var(--transition-normal);
        }

        table.dataTable tbody tr:hover {
            background: var(--bg-light);
            transform: scale(1.01);
            box-shadow: var(--shadow-sm);
        }

        table.dataTable tbody td {
            padding: var(--spacing-sm);
            vertical-align: middle;
            border-bottom: 1px solid var(--border-light);
        }

        /* Search and Length Styling */
        .dataTables_filter input {
            border: 2px solid var(--border-medium);
            border-radius: 10px;
            padding: var(--spacing-xs) var(--spacing-sm);
            transition: all var(--transition-normal);
        }

        .dataTables_filter input:focus {
            border-color: var(--color-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .dataTables_length select {
            border: 2px solid var(--border-medium);
            border-radius: 10px;
            padding: var(--spacing-xs) var(--spacing-sm);
            transition: all var(--transition-normal);
        }

        /* Pagination Styling */
        .dataTables_paginate .paginate_button {
            border-radius: var(--radius-sm) !important;
            margin: 0 2px;
        }

        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, var(--primary-color-1) 0%, var(--primary-color-2) 100%) !important;
            border: none !important;
            color: var(--text-white) !important;
        }

        .dataTables_paginate .paginate_button:hover {
            background: var(--bg-gray) !important;
            border: none !important;
            color: var(--text-dark) !important;
        }

        /* Badge Styling */
        .badge-status {
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--radius-sm);
            font-weight: 500;
            font-size: var(--font-xs);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-card {
                padding: var(--spacing-sm);
            }

            .header-title h1 {
                font-size: var(--font-lg);
            }

            .clock-display {
                font-size: var(--font-md);
                padding: var(--spacing-xs) var(--spacing-sm);
                min-width: 150px;
            }

            .content-card {
                padding: var(--spacing-sm);
                height: calc(100vh - 200px);
            }

            .logo-container {
                width: 50px;
                height: 50px;
            }

            .logo-container i {
                font-size: 24px;
            }
        }

        /* Fullscreen Mode */
        :fullscreen .main-container {
            padding: var(--spacing-lg);
        }

        :fullscreen .content-card {
            height: calc(100vh - 200px);
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--text-white);
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* No Data Message */
        .no-data-message {
            text-align: center;
            padding: 3rem;
            color: var(--text-medium);
        }

        .no-data-message i {
            font-size: 4rem;
            color: var(--border-dark);
            margin-bottom: var(--spacing-sm);
        }

        .fs-20 {
            font-size: 20pt;
        }
        .fs-15 {
            font-size: 15pt;
        }
    </style>

</head>
<body>
    <div class="main-container">
        {{-- Header Card --}}
        <div class="header-card">
            <div class="header-left">
                <div class="logo-container">
                    <i class="ti ti-calendar-event"></i>
                </div>
                <div class="header-title">
                    <h1>Jadwal Kegiatan Hari Ini</h1>
                    <p>{{ strtoupper('Unit Layanan Terpadu') }} DI {{ strtoupper($setting->instansi_singkatan) }}</p>
                </div>
            </div>
            <div class="header-right">
                <div class="clock-display">
                    <div id="clock">--:--:--</div>
                    <div class="clock-date" id="date">-- --- ----</div>
                </div>
                <button id="fullscreenBtn" class="fullscreen-btn">
                    <i class="ti ti-maximize" id="fullscreenIcon"></i>
                </button>
            </div>
        </div>

        {{-- Content Card --}}
        <div class="content-card">
            {{-- Datatable --}}
            <x-datatable 
                id="jadwalKegiatanTable" 
                :data="$jadwal_kegiatan" 
                pageLength="100"
                :columns="[
                    ['title' => 'No.', 'class' => 'text-center fs-20 text-uppercase', 'orderable' => false, 'searchable' => false, 'width' => '60px'],
                    ['title' => 'Nama Kegiatan', 'priority' => 1, 'class' => 'fs-20 text-uppercase'],
                    ['title' => 'Lokasi dan Waktu Pelaksanaan', 'priority' => 2, 'class' => 'fs-20 text-uppercase']
                ]"
                :ordering="true" 
                :responsive="true"
                :pageLength="10"
            >
                <x-slot:body>
                    @forelse ($jadwal_kegiatan as $item)
                        <tr class="text-uppercase fs-15">
                            <td class="text-center fw-semibold">
                                {{ $loop->iteration }}
                            </td>
                            <td style="width: 50%;">
                                <div class="fw-semibold text-dark">{{ $item->nama_kegiatan }}</div>
                            </td>
                            <td>
                                {{ $item->lokasi }}
                                <br />
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB
                                <br /> 
                                ({{ $item->pj_kegiatan->nama_pj }})
                                <br />
                                <span class="text-muted">{{ $item->keterangan ?: '' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="no-data-message">
                                    <i class="ti ti-calendar-off"></i>
                                    <h5>Tidak Ada Jadwal Kegiatan Hari Ini</h5>
                                    <p class="text-muted">Belum ada kegiatan yang dijadwalkan untuk hari ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </x-slot:body>
            </x-datatable>
        </div>
    </div>

    <script>
        // Real-time Clock
        function updateClock() {
            const now = new Date();
            
            // Time
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
            
            // Date
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', options);
            document.getElementById('date').textContent = dateStr;
        }

        // Update clock every second
        updateClock();
        setInterval(updateClock, 1000);

        // Fullscreen Toggle
        document.getElementById('fullscreenBtn').addEventListener('click', function() {
            const fullscreenIcon = document.getElementById('fullscreenIcon');
            
            if (document.fullscreenElement) {
                document.exitFullscreen();
                // localStorage.setItem('keepFullscreen', 'false');
            } else {
                if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                    // localStorage.setItem('keepFullscreen', 'true');
                } else if (document.documentElement.mozRequestFullScreen) {
                    document.documentElement.webkitRequestFullscreen();
                    // localStorage.setItem('keepFullscreen', 'false');
                } else if (document.documentElement.msRequestFullscreen) {
                    document.documentElement.msRequestFullscreen();
                    // localStorage.setItem('keepFullscreen', 'msie');
                }
            }
        });

        // // Update fullscreen icon
        // document.addEventListener('fullscreenchange', function() {
        //     const fullscreenIcon = document.getElementById('fullscreenIcon');
        //     if (document.fullscreenElement) {
        //         fullscreenIcon.classList.remove('ti-maximize');
        //         fullscreenIcon.classList.add('ti-minimize');
        //     } else {
        //         fullscreenIcon.classList.remove('ti-minimize');
        //         fullscreenIcon.classList.add('ti-maximize');
        //     }
        // });

        // // Auto-refresh page every 5 minutes to get latest data
        // function autoRefresh() {
        //     // Simpan status fullscreen sebelum reload
        //     if (document.fullscreenElement) {
        //         localStorage.setItem('keepFullscreen', 'true');
        //     } else {
        //         localStorage.removeItem('keepFullscreen');
        //     }
        //     location.reload();
        // }

        // // Panggil autoRefresh sesuai kebutuhan, misal setiap 30 detik
        // setTimeout(autoRefresh, 5000);

        // document.addEventListener('DOMContentLoaded', function() {
        //     if (localStorage.getItem('keepFullscreen') === 'true') {
        //         // Aktifkan fullscreen lagi
        //         let elem = document.documentElement;
        //         if (elem.requestFullscreen) {
        //             elem.requestFullscreen();
        //         }
        //         localStorage.removeItem('keepFullscreen');
        //     }
        // });

        // Add animation to rows when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('table tbody tr');
            rows.forEach((row, index) => {
                setTimeout(() => {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    row.style.transition = 'all 0.4s ease';
                    setTimeout(() => {
                        row.style.opacity = '1';
                        row.style.transform = 'translateX(0)';
                    }, 50);
                }, index * 50);
            });
        });
    </script>
</body>
</html>
