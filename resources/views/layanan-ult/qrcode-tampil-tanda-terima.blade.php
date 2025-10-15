<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dokumen Tanda Terima Layanan ULT - {{ $setting->app_name }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->favicon, 'images', 'images/default/favicon.ico') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- FullCalendar CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.css">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>
<style>
    a {
        text-decoration: none;
    }
</style>
<body>
    <div class="d-flex align-items-center justify-content-center min-vh-100">
        <div class="card shadow d-flex flex-column align-items-center justify-content-center text-center" style="max-width: 500px; padding: 20px;">
            @if ($layananULT->dokumen == 'YA' && $layananULT->tanda_terima->layananultid == $layananULT->id)
                <div id="qrCodeContainer{{ $layananULT->id }}" class="d-flex flex-column align-items-center mt-2">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $layananULT->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                </div>
            @endif
            <p>
                Scan QR code untuk membuka dokumen tanda terima dalam bentuk PDF.
            </p>
            <x-button 
                type="button" 
                class="btn btn-outline-success col"
                onclick="window.open('{{ route('tanda-terima.download', $layananULT->id) }}', '_blank')"
                rel="noopener noreferrer"
            >
                <i class="ti ti-download me-1"></i>
                Unduh Tanda Terima
            </x-button>
        </div>
    </div>
</body>
</html>
