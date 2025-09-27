<x-app>
    <x-slot:title>Detail Pengajuan</x-slot:title>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold" style="color:{{ $setting->theme_color }};">
                {{ $pengajuan->perihal }}
                <br />
                <small class="text-muted fw-semibold">
                    <i>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d F Y, H:i') }} WIB</i>
                </small>
            </h5>

            @if ($pengajuan->status === 'pending')
                <span class="badge rounded-pill px-3 py-2 bg-warning text-white">
                    <i class="ti ti-clock-hour-1"></i>
                    Menunggu Verifikasi
                </span>
            @elseif($pengajuan->status === 'approved')
                <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-success">
                    <i class="ti ti-check"></i>
                    Disetujui
                </span>
            @elseif ($pengajuan->status === 'declined')
                <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-danger">
                    <i class="ti ti-x"></i>
                    Ditolak
                </span>
            @else
                <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-danger">
                    <i class="ti ti-x"></i>
                    Dibatalkan
                </span>
            @endif
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Pengusul:</span> {{ $pengajuan->user->name ?? '-' }}
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Waktu dan Tempat:</span> 
            {{ $pengajuan->pelaksanaan === 'daring' ? 'Meeting Online' : $pengajuan->tempat_pertemuan }}, 
            {{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d F Y, H:i') }} WIB
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Pelaksanaan :</span> 
            {{ $pengajuan->pelaksanaan === 'daring' ? 'Meeting Online' : 'Secara Tatap Muka' }}
        </div>
        @if ($pengajuan->pelaksanaan === 'luring')
            <span class="fw-semibold">Tempat Pertemuan:</span> 
            <div class="mb-2 bg-light p-3 rounded-3">
                {!! format_text($pengajuan->tempat_pertemuan) ?? '-' !!}
            </div>
        @endif
        <span class="fw-semibold">Deskripsi:</span> 
        <div class="mb-2 bg-light p-3 rounded-3">
            {!! format_text($pengajuan->deskripsi) ?? '-' !!}
        </div>
        @if ($pengajuan->status === 'declined' || $pengajuan->status === 'canceled')
            <span class="fw-semibold">Catatan Penolakkan / Dibatalkan:</span> 
            <div class="mb-2 bg-light p-3 rounded-3">
                {!! format_text($pengajuan->catatan) ?? '-' !!}
            </div>
        @endif
        @if ($pengajuan->status === 'approved' && $pengajuan->tempat_pertemuan === 'daring')
            <hr />
            <x-button 
                type="button"
                onclick="window.location.href='{{ route('meet.index', $pengajuan->id) }}'" 
                class="btn-success text-white ms-auto d-block"
            >
                <i class="ti ti-camera"></i> Mulai Pertemuan
            </x-button>
        @endif
        @if ($pengajuan->status === 'pending' && auth()->user()->roles->id != 1)
            <hr />
            <x-button 
                type="button"
                onclick="window.location.href='{{ route('pengajuan.edit', $pengajuan->id) }}'" 
                class="btn-primary text-white ms-auto d-block"
            >
                <i class="ti ti-pencil me-2"></i> Tindak Lanjut Audiensi
            </x-button>
        @endif
    </div>
</x-app>