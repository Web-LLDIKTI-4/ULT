<x-app>
    @if (auth()->user()->roles->id === 1)
        <x-slot:title>Layanan</x-slot:title>
    @else
        <x-slot:title>Operator ULT</x-slot:title>
    @endif
    <x-slot:breadcrumb>Detail Layanan ULT</x-slot:breadcrumb>

    <x-alert />
    <div class="card shadow-lg border-0 p-4 mb-4" style="max-width: 700px; margin:auto;">
        <div class="d-flex align-items-center mb-3">
            <div class="flex-shrink-0">
                <span class="avatar bg-primary text-white rounded-circle" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                    <i class="ti ti-user"></i>
                </span>
            </div>
            <div class="flex-grow-1 ms-3">
                <h4 class="mb-0">{{ $layananULT->nama }}</h4>
                <small class="text-muted">{{ $layananULT->user->email ?? '-' }}</small>
            </div>
        </div>
        <hr>
        <div class="row mb-2">
            <div class="col-6 mb-2">
                <strong>Jenis Layanan:</strong><br>
                {{ $layananULT->klasifikasi_layanan->nama_klasifikasi ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Tanggal:</strong><br>
                {{ \Carbon\Carbon::parse($layananULT->tanggal_masuk)->format('d M Y') }}
            </div>
            <div class="col-6 mb-2">
                <strong>Tim Kerja:</strong><br>
                {{ $layananULT->tim_kerja->nama_tim ?? '-' }}
            </div>
        </div>
        <hr>
        <div class="mb-3">
            <strong>Deskripsi layananULT:</strong>
            <div class="bg-light rounded p-2 mt-1">{{ $layananULT->deskripsi }}</div>
        </div>
        <div class="d-flex flex-column flex-md-row gap-3">
            @if($layananULT->bukti_tindaklanjut)
                <div class="mb-3 col-6">
                    <strong>Bukti Tindak Lanjut:</strong>
                    <div class="mt-1">
                        {{ $layananULT->bukti_tindaklanjut }}
                        {{-- <a href="{{ asset('storage/' . $layananULT->bukti_tindaklanjut) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-file"></i> Lihat Bukti
                        </a> --}}
                    </div>
                </div>
            @endif
        </div>
        <div class="text-end">
            <a href="{{ route('ult.edit', $layananULT->id) }}" class="btn btn-primary">
                <i class="ti ti-edit"></i> Edit
            </a>
        </div>
    </div>
    <div class="card p-3" style="max-width: 700px; margin:auto;">
        <h5 class="mb-3">Log Aktivitas Layanan ULT</h5>
        @if($logs->isEmpty())
            <p class="text-muted">Tidak ada log aktivitas untuk layanan ULT ini.</p>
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