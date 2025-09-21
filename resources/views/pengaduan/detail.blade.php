<x-app>
    @if (auth()->user()->roles->id === 1 || auth()->user()->roles->id === 5)
        <x-slot:title>Layanan</x-slot:title>
    @else
        <x-slot:title>Operator</x-slot:title>
    @endif
    <x-slot:breadcrumb>Detail Layanan</x-slot:breadcrumb>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col">
            <div class="d-flex align-items-center mb-3">
                <div class="flex-shrink-0">
                    <span class="avatar bg-primary text-white rounded-circle" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="ti ti-user"></i>
                    </span>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h4 class="mb-0">{{ $layanan->nama }}</h4>
                    <small class="text-muted">{{ $layanan->user->email ?? '-' }}</small>
                </div>
                <span class="badge bg-{{ $layanan->status == 'pending' ? 'warning' : ($layanan->status_layanan->id == 1 ? 'success' : 'warning') }} ms-3">
                    {{ ucfirst($layanan->status_layanan->nama_status) }}
                </span>
            </div>
            <hr>
            <div class="row mb-2">
                <div class="col-6 mb-2">
                    <strong>Kategori Pelapor:</strong><br>
                    {{ $layanan->kategori_pelapor->nama_kategori ?? '-' }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Klasifikasi Layanan:</strong><br>
                    {{ $layanan->klasifikasi_layanan->nama_klasifikasi ?? '-' }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Tanggal Masuk:</strong><br>
                    {{ \Carbon\Carbon::parse($layanan->tanggal)->format('d M Y') }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Tim Kerja:</strong><br>
                    {{ $layanan->tim_kerja->nama_tim ?? '-' }}
                </div>
            </div>
            <hr>
            <div class="mb-3">
                <strong>Deskripsi layanan:</strong>
                <div class="bg-light rounded p-2 mt-1">{{ $layanan->deskripsi }}</div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                @if($layanan->bukti_tindaklanjut)
                <div class="mb-3 col-6">
                    <strong>Bukti Tindak Lanjut:</strong>
                    <div class="mt-1">
                        {{ $layanan->bukti_tindaklanjut }}
                        {{-- <a href="{{ asset('storage/' . $layanan->bukti_tindaklanjut) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-file"></i> Lihat Bukti
                        </a> --}}
                    </div>
                </div>
                @endif
                @if($layanan->tanggal_tindaklanjut)
                <div class="mb-3 col-6">
                    <strong>Tanggal Tindak Lanjut:</strong>
                    <div class="mt-1">{{ \Carbon\Carbon::parse($layanan->tanggal_tindaklanjut)->format('d M Y') }}</div>
                </div>
                @endif
            </div>
            <div class="text-end">
                @if (auth()->user()->roles->id === 3)
                    <a href="{{ route('layanan.edit', $layanan->id) }}" class="btn btn-info">
                        <i class="ti ti-pencil"></i> Edit
                    </a>
                @endif
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('layanan.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </div>
        <div class="card p-3 align-self-start" style="max-height: 700px; overflow-y: auto;">
            <h5 class="mb-3">Log Aktivitas layanan</h5>
            @if($logs->isEmpty())
                <p class="text-muted">Tidak ada log aktivitas untuk layanan ini.</p>
            @else
                <ul class="list-group">
                    @foreach($logs as $log)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="">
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
    </div>
</x-app>