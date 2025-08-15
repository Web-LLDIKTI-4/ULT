<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Meeting</x-slot:title>

@php
    $appId = config('services.jitsi.app_id');
    $roomName = $appId . '/' . \Illuminate\Support\Str::slug($pengajuan->perihal . '-' . $pengajuan->id, '_');
    $start = \Carbon\Carbon::parse($pengajuan->tanggal_pertemuan . ' ' . $pengajuan->waktu_pertemuan_start);
    $end   = \Carbon\Carbon::parse($pengajuan->tanggal_pertemuan . ' ' . $pengajuan->waktu_pertemuan_end);
    $now   = \Carbon\Carbon::now();
@endphp

@if($now->between($start, $end))
    {{-- Tampilkan Jitsi --}}
    <div id="jaas-container" style="height: 500px; width: 100%;"></div>

    <script src="https://8x8.vc/{{ $appId }}/external_api.js" async></script>
    <script type="text/javascript">
        window.onload = () => {
            const api = new JitsiMeetExternalAPI("8x8.vc", {
                roomName: "{{ $roomName }}",
                parentNode: document.querySelector('#jaas-container'),
                userInfo: {
                    displayName: "{{ Auth::user()->name }}"
                }
            });
        }
    </script>
@else
    {{-- Pesan kalau meeting belum mulai atau sudah selesai --}}
    @if($now->lt($start))
        <div class="card p-3">
            Meeting akan dimulai pada {{ $start->format('d M Y H:i') }}.
        </div>
    @elseif($now->gt($end))
        <div class="card p-3">
            Meeting telah berakhir pada {{ $end->format('d M Y H:i') }}.
        </div>
    @endif
@endif
</x-app>
  
