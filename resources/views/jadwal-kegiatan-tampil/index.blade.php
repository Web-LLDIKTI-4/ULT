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

        <div class="mt-5 col" style="max-height: 100vh;">
            {{-- Datatable --}}
            <x-datatable 
                id="jadwalKegiatanTable" 
                :data="$jadwal_kegiatan" 
                paging="true"
                :columns="[
                    ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                    ['title' => 'Nama Kegiatan', 'priority' => 3],
                    ['title' => 'PJ Kegiatan', 'priority' => 4],
                    ['title' => 'Lokasi', 'priority' => 5],
                    ['title' => 'Tanggal', 'priority' => 2],
                    ['title' => 'Keterangan', 'priority' => 6],
                    ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
                ]"
                :ordering="true" 
                :responsive="true"
            >
                <x-slot:body>
                    @foreach ($jadwal_kegiatan as $item)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>
                            <td>{{ $item->nama_kegiatan }}</td>
                            <td>{{ $item->pj_kegiatan->nama_pj }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                            <td>{{ $item->keterangan }}</td>
                            <td></td> {{-- Kolom kosong untuk control icon --}}
                        </tr>
                    @endforeach
                </x-slot:body>
            </x-datatable>
        </div>
    </div>
</body>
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
