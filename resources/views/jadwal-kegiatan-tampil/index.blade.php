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

        <div class="mt-5 col" style="max-height: 100vh;">
            <!-- Data Table -->
            <x-table :data="$jadwal_kegiatan">
                <thead>
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row">
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Kegiatan</th>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal_kegiatan as $item)
                        {{-- Mobile View --}}
                        <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($jadwal_kegiatan->currentPage() - 1) * $jadwal_kegiatan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->nama_kegiatan }}
                                <br />
                                <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</span>
                            </td>
                        </tr>
                        <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                            <td colspan="2" class="whitespace-nowrap bg-light">
                                <strong>Tanggal : </strong> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB
                                <br />
                                <strong>Nama Kegiatan : </strong> {{ $item->nama_kegiatan }}
                                <br />
                                <strong>Lokasi : </strong> {{ $item->lokasi }}
                                <br />
                                <strong>Keterangan : </strong> {!! format_text($item->keterangan) !!}
                            </td>
                        </tr>

                        {{-- Desktop View --}}
                        <tr class="d-md-table-row d-none">
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($jadwal_kegiatan->currentPage() - 1) * $jadwal_kegiatan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                            <td class="whitespace-nowrap">{{ $item->nama_kegiatan }}</td>
                            <td class="whitespace-nowrap">{{ $item->lokasi }}</td>
                            <td class="whitespace-nowrap">{{ $item->keterangan }}</td>
                        </tr>
                    @empty
                        <tr class="d-md-none d-table-row">
                            <td colspan="2" class="text-center text-muted py-4">Data jadwal kegiatan tidak tersedia.</td>
                        </tr>
                        <tr class="d-md-table-row d-none">
                            <td colspan="5" class="text-center text-muted py-4">Data jadwal kegiatan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table>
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
