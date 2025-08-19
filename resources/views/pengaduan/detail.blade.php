<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    @if (auth()->user()->roles->id === 1)
        <x-slot:title>Layanan</x-slot:title>
    @else
        <x-slot:title>Operator</x-slot:title>
    @endif
    <x-slot:breadcrumb>Detail Pengaduan</x-slot:breadcrumb>

    <x-alert />
    <div class="card shadow-lg border-0 p-4 mb-4" style="max-width: 700px; margin:auto;">
        <div class="d-flex align-items-center mb-3">
            <div class="flex-shrink-0">
                <span class="avatar bg-primary text-white rounded-circle" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                    <i class="ti ti-user"></i>
                </span>
            </div>
            <div class="flex-grow-1 ms-3">
                <h4 class="mb-0">{{ $pengaduan->nama_pelapor }}</h4>
                <small class="text-muted">{{ $pengaduan->user->email ?? '-' }}</small>
            </div>
            <span class="badge bg-{{ $pengaduan->status == 'pending' ? 'warning' : ($pengaduan->status_layanan->id == 1 ? 'success' : 'warning') }} ms-3">
                {{ ucfirst($pengaduan->status_layanan->nama_status) }}
            </span>
        </div>
        <hr>
        <div class="row mb-2">
            <div class="col-6 mb-2">
                <strong>Kategori Pelapor:</strong><br>
                {{ $pengaduan->kategori_pelapor->nama_kategori ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Klasifikasi Layanan:</strong><br>
                {{ $pengaduan->klasifikasi_layanan->nama_klasifikasi ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Tanggal Masuk:</strong><br>
                {{ \Carbon\Carbon::parse($pengaduan->tanggal_masuk)->format('d M Y') }}
            </div>
            <div class="col-6 mb-2">
                <strong>Tim Kerja:</strong><br>
                {{ $pengaduan->tim_kerja->nama_tim ?? '-' }}
            </div>
        </div>
        <hr>
        <div class="mb-3">
            <strong>Deskripsi Pengaduan:</strong>
            <div class="bg-light rounded p-2 mt-1">{{ $pengaduan->deskripsi_pengaduan }}</div>
        </div>
        <div class="d-flex flex-column flex-md-row gap-3">
            @if($pengaduan->bukti_tindak_lanjut)
            <div class="mb-3 col-6">
                <strong>Bukti Tindak Lanjut:</strong>
                <div class="mt-1">
                    {{ $pengaduan->bukti_tindak_lanjut }}
                    {{-- <a href="{{ asset('storage/' . $pengaduan->bukti_tindak_lanjut) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-file"></i> Lihat Bukti
                    </a> --}}
                </div>
            </div>
            @endif
            @if($pengaduan->tanggal_tindak_lanjut)
            <div class="mb-3 col-6">
                <strong>Tanggal Tindak Lanjut:</strong>
                <div class="mt-1">{{ \Carbon\Carbon::parse($pengaduan->tanggal_tindak_lanjut)->format('d M Y') }}</div>
            </div>
            @endif
        </div>
        <div class="text-end">
            <a href="{{ route('pengaduan.edit', $pengaduan->id) }}" class="btn btn-primary">
                <i class="ti ti-edit"></i> Edit
            </a>
        </div>
    </div>
    <div class="card p-3" style="max-width: 700px; margin:auto;">
        <h5 class="mb-3">Log Aktivitas Pengaduan</h5>
        @if($logs->isEmpty())
            <p class="text-muted">Tidak ada log aktivitas untuk pengaduan ini.</p>
        @else
            <ul class="list-group">
                @foreach($logs as $log)
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold">{{ $log->activity }}</div>
                            {{ $log->description }}
                        </div>
                        <span class="text-muted">
                            <i>{{ $log->created_at->diffForHumans() }}</i>
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app>