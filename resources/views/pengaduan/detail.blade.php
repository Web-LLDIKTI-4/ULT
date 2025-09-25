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
                    <h4 class="mb-0">{{ $pengaduan->identitas_pelapor }}</h4>
                    <small class="text-muted">{{ $pengaduan->nama_instansi ?? '-' }}</small>
                </div>
                <span class="badge bg-{{ $pengaduan->status == 'Tertutup' ? 'warning' : ($pengaduan->status_pengaduan->id == 1 ? 'success' : 'warning') }} ms-3">
                    {{ ucfirst($pengaduan->status_pengaduan->nama_status_pengaduan) }}
                </span>
            </div>
            <hr>
            <div class="row mb-2">
                @if($pengaduan->nomor_agenda)
                    <div class="col-6 mb-2">
                        <strong>Nomor Agenda :</strong><br>
                        {{ $pengaduan->nomor_agenda ?? '-' }}
                    </div>
                @endif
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
                    {{ \Carbon\Carbon::parse($pengaduan->tanggal)->format('d M Y') }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Tim Kerja:</strong><br>
                    {{ $pengaduan->tim_kerja->nama_tim ?? '-' }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Platform Pengaduan :</strong><br>
                    {{ $pengaduan->platform_pengaduan->nama_platform ?? '-' }}
                </div>
            </div>
            <hr>
            <div class="mb-3">
                <strong>Deskripsi Pengaduan:</strong>
                <div class="bg-light rounded p-2 mt-1">{{ $pengaduan->deskripsi }}</div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                @if($pengaduan->deskripsi_tindaklanjut)
                <div class="mb-3 col-6">
                    <strong>Deskripsi Tindak Lanjut:</strong>
                    <div class="mt-1">
                        {{ $pengaduan->deskripsi_tindaklanjut }}
                        {{-- <a href="{{ asset('storage/' . $pengaduan->bukti_tindaklanjut) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-file"></i> Lihat Bukti
                        </a> --}}
                    </div>
                </div>
                @endif
                @if($pengaduan->tanggal_tindaklanjut)
                <div class="mb-3 col-6">
                    <strong>Tanggal Tindak Lanjut:</strong>
                    <div class="mt-1">{{ \Carbon\Carbon::parse($pengaduan->tanggal_tindaklanjut)->format('d M Y') }}</div>
                </div>
                @endif
            </div>
            @if ($pengaduan->bukti_dokumen_tindaklanjut === 'ADA')
                @php
                    // Ambil koleksi bukti (relasi hasMany: buktiTindaklanjut)
                    if ($pengaduan->relationLoaded('bukti_tindaklanjut')) {
                        $buktiFiles = $pengaduan->bukti_tindaklanjut;
                    } elseif (method_exists($pengaduan, 'bukti_tindaklanjut')) {
                        $buktiFiles = $pengaduan->bukti_tindaklanjut()->get();
                    } else {
                        $buktiFiles = collect();
                    }
                @endphp

                @if ($buktiFiles->count())
                    <div class="mb-3 col-12">
                        <strong>Bukti Tindak Lanjut:</strong>
                        <ul class="list-unstyled mt-2">
                            @foreach ($buktiFiles as $i => $bukti)
                                @php
                                    $filename = $bukti->file_name;
                                @endphp
                                @if($filename)
                                    <li class="mb-1">
                                        <a href="{{ asset('storage/dokumen-bukti-tindaklanjut/' . $filename) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="ti ti-file"></i> Lihat File {{ $i + 1 }} ({{ $filename }})
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
            <div class="text-end">
                @if (auth()->user()->roles->id === 3)
                    <x-button type="button" onclick="window.location.href='{{ route('pengaduan.edit', $pengaduan->id) }}'" class="btn btn-info">
                        <i class="ti ti-pencil"></i> Edit
                    </x-button>
                @endif
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('pengaduan.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </div>
        <div class="card p-3 align-self-start" style="max-height: 700px; overflow-y: auto;">
            <h5 class="mb-3">Log Aktivitas Pengaduan</h5>
            @if($logs->isEmpty())
                <p class="text-muted">Tidak ada log aktivitas untuk pengaduan ini.</p>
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