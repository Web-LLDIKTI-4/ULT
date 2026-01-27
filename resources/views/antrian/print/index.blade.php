<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Antrian - {{ $setting->app_name }}</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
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

        .print-card {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            width: 100%;
            max-width: 800px;
        }

        .print-card img {
            width: 500px;
            height: auto;
            margin-bottom: 2rem;
        }

        .print-button {
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 3rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: var(--shadow);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100%;
        }

        .print-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 12px -1px rgba(0, 0, 0, 0.2);
        }

        .print-button:active:not(:disabled) {
            transform: translateY(0);
        }

        /* Alert Styles */
        .alert-container {
            margin-bottom: 1.5rem;
            width: 100%;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert i {
            font-size: 1.25rem;
        }

        .print-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .print-button i {
            margin-right: 0.5rem;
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
                padding: 1rem;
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

            .print-card {
                padding: 2rem 1.5rem;
            }

            .print-card img {
                width: 120px;
            }

            .print-button {
                padding: 0.875rem 1.5rem;
                font-size: 0.9rem;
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
                    <i class="ti ti-printer"></i>
                </div>
                <div class="header-title">
                    <h1>Antrian</h1>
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
            <div class="print-card">
                <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Logo">

                <div id="alertContainer" class="alert-container" style="display: none;"></div>
                <form action="{{ route('antrian.print.struk') }}" method="POST" id="cetakForm">
                    @csrf
                    <button type="submit" id="cetakButton" class="print-button">
                        <i class="ti ti-printer"></i>
                        Cetak Nomor Antrian
                    </button>
                </form>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer-section">
            <p><strong>{{ $setting->instansi }}</strong> - {{ $setting->instansi_singkatan }}</p>
            <p>© {{ date('Y') }} Sistem Antrian. All rights reserved.</p>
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

        // Show Alert Function
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const iconClass = type === 'success' ? 'ti-circle-check' : 'ti-alert-circle';
            
            alertContainer.innerHTML = `
                <div class="alert alert-${type}">
                    <i class="ti ${iconClass}"></i>
                    <span>${message}</span>
                </div>
            `;
            alertContainer.style.display = 'block';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                alertContainer.style.display = 'none';
            }, 7000);
        }

        // Print form handling
        document.getElementById('cetakForm').addEventListener('submit', function (e) {
            e.preventDefault();
            
            // Hide previous alert
            document.getElementById('alertContainer').style.display = 'none';
            
            console.log('🖨️ Starting print request...');
            
            // Show loading state
            const cetakButton = document.getElementById('cetakButton');
            cetakButton.disabled = true;
            cetakButton.innerHTML = '<i class="ti ti-loader-2"></i>Memproses...';
            
            const formData = new FormData(this);
            const csrfToken = document.querySelector('input[name="_token"]').value;
            
            console.log('📝 Form action:', this.action);
            console.log('🔑 CSRF Token:', csrfToken);
            
            fetch(this.action, {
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
                
                return response.clone().json().catch(() => {
                    return response.text().then(text => {
                        console.error('❌ Non-JSON response:', text.substring(0, 500));
                        throw new Error('Server tidak mengembalikan JSON. Status: ' + response.status);
                    });
                });
            })
            .then(data => {
                console.log('✅ Response data:', data);
                
                if (data.status === 'success') {
                    // Success feedback via alert
                    showAlert('success', 'Berhasil! Nomor antrian: ' + data.queue_number);
                    
                    console.log('✅ Print success:', data.queue_number);
                    
                    // Reset button
                    cetakButton.innerHTML = '<i class="ti ti-printer"></i>Cetak Nomor Antrian';
                    cetakButton.disabled = false;
                } else {
                    // Error dari server
                    console.error('❌ Server error:', data.message);
                    throw new Error(data.message || 'Gagal mencetak struk');
                }
            })
            .catch(error => {
                console.error('❌ Fetch error:', error);
                
                // Error feedback via alert
                let errorMsg = error.message || 'Network error';
                showAlert('danger', errorMsg);
                
                // Reset button
                cetakButton.innerHTML = '<i class="ti ti-printer"></i>Cetak Nomor Antrian';
                cetakButton.disabled = false;
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // F11 for fullscreen
            if (e.key === 'F11') {
                e.preventDefault();
                document.getElementById('fullscreenBtn').click();
            }
            
            // Space or Enter for print
            if (e.code === 'Space' || e.code === 'Enter') {
                if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'INPUT') {
                    e.preventDefault();
                    document.getElementById('cetakButton').click();
                }
            }
        });
    </script>
</body>
</html>