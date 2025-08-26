@php
$setting = \App\Models\Setting::first();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Jadwal Kegiatan Hari Ini - {{ $setting->app_name }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}">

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
    <div class="card p-3 d-flex flex-column flex-md-row justify-content-between gap-5" style="min-height: 100vh; max-height: 100vh;">
        <button id="fullscreenBtn" class="btn position-absolute top-0 end-0 text-muted fs-4">
            <i class="ti ti-maximize" id="fullscreenIcon"></i>
        </button>

        <div class="col" id="calendar"></div>

        <div class="col" style="max-height: 100vh;">
            <h1>Jadwal Kegiatan Hari Ini</h1>
            <ul class="list-unstyled">
                @forelse ($jadwal_kegiatan_today as $event)
                    <li class="mb-3 p-3 border rounded-4 shadow-sm bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0">{{ $event->nama_kegiatan }}</h5>
                            <span class="badge bg-primary">{{ \Carbon\Carbon::parse($event->tanggal_kegiatan_mulai)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="mb-1">
                            <strong>Bersangkutan:</strong> {{ $event->bersangkutan }}
                        </div>
                        <div class="mb-1">
                            <strong>Lokasi:</strong> {{ $event->lokasi }}
                        </div>
                        <div>
                            <strong>Keterangan:</strong> {{ $event->keterangan }}
                        </div>
                    </li>
                @empty
                    <li class="text-muted py-5">Tidak ada kegiatan hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</body>
    {{-- FullCalendar --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js"></script>
    <script> 
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth, timeGridWeek, timeGridDay'
                },  
                locale: 'id',
                timeZone: 'Asia/Jakarta',
                events: @json($events)
            });
            calendar.render();
        });
    </script>

    <script>
        document.getElementById('fullscreenBtn').addEventListener('click', function() {
            var card = document.querySelector('.card');
            var fullscreenIcon = document.getElementById('fullscreenIcon');
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                if (card.requestFullscreen) {
                    card.requestFullscreen();
                } else if (card.webkitRequestFullscreen) {
                    card.webkitRequestFullscreen();
                } else if (card.msRequestFullscreen) {
                    card.msRequestFullscreen();
                }
            }
        });

        document.addEventListener('fullscreenchange', function() {
            var fullscreenIcon = document.getElementById('fullscreenIcon');
            if (document.fullscreenElement) {
                fullscreenIcon.classList.remove('ti-maximize');
                fullscreenIcon.classList.add('ti-minimize');
            } else {
                fullscreenIcon.classList.remove('ti-minimize');
                fullscreenIcon.classList.add('ti-maximize');
            }
        });
    </script>
</html>