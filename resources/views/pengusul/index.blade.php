<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Pengusul Dashboard</x-slot:title>

    @if ($pengajuan)
        <div class="mb-4 p-4 border-1 rounded-3 shadow-lg" style="background: linear-gradient(120deg, #f8f9fa 60%, 
            @if ($pengajuan->status === 'pending') #ffc108 100% 
            @elseif($pengajuan->status === 'approved') #31ce36 100% 
            @else #dc3545 100% 
            @endif
        );">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold" style="color:{{ $setting->theme_color }};">
                    <i class="bi bi-file-earmark-text me-2"></i>{{ $pengajuan->perihal }}
                </h5>
                @if ($pengajuan->status === 'pending')
                    <span class="badge rounded-pill px-3 py-2 bg-warning text-white">
                        <i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi
                    </span>
                @elseif ($pengajuan->status === 'approved')
                    <span class="badge rounded-pill px-3 py-2 bg-success text-white">
                        <i class="bi bi-check-circle me-1"></i>Disetujui
                    </span>
                @else
                    <span class="badge rounded-pill px-3 py-2 bg-danger text-white">
                        <i class="bi bi-x-circle me-1"></i>Ditolak
                    </span>
                @endif
            </div>
            <ul class="list-unstyled mb-3">
                <li class="mb-2">
                    <span class="fw-semibold text-secondary"><i class="bi bi-calendar-event me-2"></i>Tanggal Pengajuan:</span>
                    <i class="ms-1">
                        {{ $pengajuan->created_at->format('d F Y, H:i') }} WIB
                    </i>
                </li>
                <li class="mb-2">
                    <span class="fw-semibold text-secondary"><i class="bi bi-person me-2"></i>Pengusul:</span>
                    <span class="ms-1">{{ $pengajuan->user->name }}</span>
                </li>
                <li class="mb-2">
                    <span class="fw-semibold text-secondary"><i class="bi bi-calendar-event me-2"></i>Tanggal Pertemuan Yang Diajukan:</span>
                    <i class="ms-1">
                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_pertemuan)->format('d F Y') }},
                        {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_start)->locale('id')->isoFormat('HH:mm') }}
                         - 
                        {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_end)->locale('id')->isoFormat('HH:mm') }} WIB
                    </i>
                </li>
                <li class="mb-2">
                    <span class="fw-semibold text-secondary"><i class="bi bi-info-circle me-2"></i>Deskripsi:</span>
                    <span class="ms-1">{{ $pengajuan->deskripsi }}</span>
                </li>
                @if ($pengajuan->status === 'declined')
                    <li class="mb-2">
                        <span class="fw-semibold text-secondary"><i class="bi bi-info-circle me-2"></i>Catatan Penolakkan:</span>
                        <span class="ms-1">{{ $pengajuan->catatan }}</span>
                    </li>
                @endif
            </ul>
            @if ($pengajuan->status === 'approved' && $pengajuan->tempat_pertemuan === 'daring')
                <x-button 
                    onclick="window.location.href='{{ route('meet.index', $pengajuan->id) }}'" 
                    class="btn-custom ms-auto d-block" 
                    theme_color="{{ $setting->theme_color }}"
                >
                    <i class="bi bi-camera-video me-2"></i>Mulai Pertemuan
                </x-button>
            @endif
            {{-- <div class="text-end">
                <a href="#" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="bi bi-eye"></i> Detail
                </a>
            </div> --}}
        </div>
    @else
        <div class="card p-3">
            Welcome to the Pengusul Dashboard!.
        </div>
    @endif
</x-app>
