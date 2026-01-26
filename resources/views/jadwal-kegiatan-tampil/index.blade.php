<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Jadwal Kegiatan Hari Ini - {{ $setting->app_name }}</title>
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
            --primary-dark: #4338ca;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-white: #ffffff;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --font-size-table: 15pt;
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

        /* Table */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-custom thead th {
            background: var(--bg-light);
            color: var(--text-dark);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: var(--font-size-table);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-custom thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 80px;
        }

        .table-custom thead th:last-child {
            border-top-right-radius: 12px;
        }

        .table-custom tbody tr {
            transition: all 0.3s;
            border-bottom: 1px solid var(--border-color);
        }

        .table-custom tbody tr:hover {
            background: var(--bg-light);
        }

        .table-custom tbody td {
            padding: 1.25rem 1rem;
            vertical-align: top;
        }

        .table-custom tbody tr:last-child {
            border-bottom: none;
        }

        .table-no {
            text-align: center;
            font-weight: 600;
            color: var(--text-dark);
            font-size: var(--font-size-table);
            width: 5%;
        }

        .table-nama-kegiatan {
            width: 47.5%;
        }

        .table-lokasi {
            width: 47.5%;
        }

        .kegiatan-title {
            font-weight: 600;
            color: var(--text-dark);
            font-size: var(--font-size-table);
            margin-bottom: 0.25rem;
        }

        .kegiatan-detail {
            color: var(--text-muted);
            font-size: var(--font-size-table);
            line-height: 1.6;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        .empty-state h5 {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 0.875rem;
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

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 0;
            }

            .header-section {
                padding: 1rem;
            }

            .header-icon {
                width: 48px;
                height: 48px;
                font-size: 24px;
            }

            .header-title h1 {
                font-size: 1.125rem;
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

            .footer-section {
                padding: 1rem 1.5rem;
            }

            .footer-section p {
                font-size: 0.8rem;
            }

            .table-custom {
                font-size: 0.875rem;
            }

            .table-custom thead th,
            .table-custom tbody td {
                padding: 0.75rem 0.5rem;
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
                    <i class="ti ti-calendar-event"></i>
                </div>
                <div class="header-title">
                    <h1>Jadwal Kegiatan Hari Ini</h1>
                    <p>Unit Layanan Terpadu {{ $setting->instansi_singkatan }}</p>
                </div>
            </div>
            <div class="header-right">
                <div class="clock-box">
                    <div class="clock-time" id="clock">--:--:--</div>
                    <div class="clock-date" id="date">-- --- ----</div>
                </div>
                <button id="fullscreenBtn" class="btn-fullscreen">
                    <i class="ti ti-maximize" id="fullscreenIcon"></i>
                </button>
            </div>
        </div>

        {{-- Content --}}
        <div class="content-section">
            <table class="table-custom" id="jadwalTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="table-nama-kegiatan">Nama Kegiatan</th>
                        <th class="table-lokasi">Lokasi & Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal_kegiatan as $item)
                        <tr>
                            <td class="table-no">{{ $loop->iteration }}</td>
                            <td>
                                <div class="kegiatan-title">{{ $item->nama_kegiatan }}</div>
                            </td>
                            <td>
                                <div class="kegiatan-detail">
                                    <strong>{{ $item->lokasi }}</strong><br>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB<br>
                                    PJ: {{ $item->pj_kegiatan->nama_pj }}<br>
                                    @if($item->keterangan)
                                        <span style="color: #94a3b8;">{{ $item->keterangan }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="ti ti-calendar-off"></i>
                                    <h5>Tidak Ada Jadwal Kegiatan</h5>
                                    <p>Belum ada kegiatan yang dijadwalkan untuk hari ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="footer-section">
            <p><strong>{{ $setting->instansi }}</strong> - {{ $setting->instansi_singkatan }}</p>
            <p>© {{ date('Y') }} Jadwal Kegiatan. All rights reserved.</p>
        </div>
    </div>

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

        // Auto-refresh data every 10 minutes
        function refreshData() {
            fetch('{{ route('jadwal-kegiatan.tampil.getData') }}')
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        updateTable(result.data);
                        console.log('Data refreshed at ' + new Date().toLocaleTimeString());
                    }
                })
                .catch(error => console.error('Error refreshing data:', error));
        }

        function updateTable(data) {
            const tbody = document.querySelector('#jadwalTable tbody');
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <i class="ti ti-calendar-off"></i>
                                <h5>Tidak Ada Jadwal Kegiatan</h5>
                                <p>Belum ada kegiatan yang dijadwalkan untuk hari ini</p>
                            </div>
                        </td>
                    </tr>
                `;
            } else {
                let html = '';
                data.forEach((item, index) => {
                    const tanggal = new Date(item.tanggal);
                    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                    const tanggalFormatted = tanggal.toLocaleDateString('id-ID', options);
                    
                    html += `
                        <tr>
                            <td class="table-no">${index + 1}</td>
                            <td>
                                <div class="kegiatan-title">${item.nama_kegiatan}</div>
                            </td>
                            <td>
                                <div class="kegiatan-detail">
                                    <strong>${item.lokasi}</strong><br>
                                    ${tanggalFormatted} WIB<br>
                                    PJ: ${item.pj_kegiatan.nama_pj}<br>
                                    ${item.keterangan ? '<span style="color: #94a3b8;">' + item.keterangan + '</span>' : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }
        }

        setInterval(refreshData, 600000); // 10 minutes
    </script>
</body>
</html>
