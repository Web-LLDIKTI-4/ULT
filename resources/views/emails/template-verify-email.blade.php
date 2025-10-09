<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 32px 24px 24px 24px;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
        }
        .header h1 {
            font-size: 1.5rem;
            margin: 0 0 6px 0;
            color: #2d3a4a;
        }
        .content h2 {
            font-size: 1.1rem;
            color: #2d3a4a;
            margin-bottom: 12px;
        }
        .verification-btn {
            display: inline-block;
            background: #4f8cff;
            color: #fff !important;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 22px;
            font-weight: 600;
            margin: 18px 0 10px 0;
            font-size: 1rem;
        }
        .verification-btn:hover {
            background: #2563eb;
        }
        .info {
            background: #f1f5f9;
            border-left: 3px solid #4f8cff;
            padding: 10px 14px;
            border-radius: 5px;
            margin: 18px 0 12px 0;
            color: #444;
            font-size: 0.97rem;
        }
        .footer {
            text-align: center;
            color: #888;
            font-size: 0.95rem;
            margin-top: 28px;
        }
        .url-box {
            background: #f6f8fa;
            color: #555;
            font-family: monospace;
            padding: 8px 10px;
            border-radius: 4px;
            font-size: 0.97rem;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $appName }}</h1>
            <div style="font-size:1.05rem; color:#4f8cff;">Selamat Datang, {{ $user->name }}!</div>
        </div>
        <div class="content">
            <h2>Verifikasi alamat email Anda</h2>
            <p>Klik tombol di bawah ini untuk mengaktifkan akun Anda:</p>
            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="verification-btn">Verifikasi Email</a>
            </div>
            <div class="info">
                Tautan ini akan kedaluwarsa dalam 30 menit.<br>
                Jika Anda tidak mendaftar, abaikan email ini.
            </div>
            <p style="margin-bottom: 6px;">Atau salin tautan ini ke browser Anda:</p>
            <div class="url-box">{{ $verificationUrl }}</div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ $appName }}<br>
            <a href="{{ $appUrl }}" style="color:#4f8cff; text-decoration:none;">Kunjungi situs web kami.</a>
        </div>
    </div>
</body>
</html>
