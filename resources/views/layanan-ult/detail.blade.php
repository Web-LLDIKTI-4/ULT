<x-app>
    @if (auth()->user()->roles->id === 1 || auth()->user()->roles->id === 5)
        <x-slot:title>Layanan ULT</x-slot:title>
    @else
        <x-slot:title>Operator ULT</x-slot:title>
    @endif
    <x-slot:breadcrumb>Detail Layanan ULT</x-slot:breadcrumb>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="card shadow-lg border-0 p-4 mb-4 col align-self-start">
            <div class="d-flex align-items-center mb-3">
                <div class="flex-shrink-0">
                    <span class="avatar bg-primary text-white rounded-circle" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="ti ti-user"></i>
                    </span>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h4 class="mb-0">{{ $layananULT->nama }}</h4>
                    <small class="text-muted">{{ $layananULT->nama_instansi }}</small>
                </div>
            </div>
            <hr>
            <div class="row mb-2">
                <div class="col-6 mb-2">
                    <strong>Klasifikasi Layanan :</strong><br>
                    {{ $layananULT->klasifikasi_layanan->nama_klasifikasi ?? '-' }}
                </div>
                <div class="col-6 mb-2">
                    <strong>Tanggal:</strong><br>
                    {{ \Carbon\Carbon::parse($layananULT->tanggal_masuk)->format('d F Y') }}
                </div>
                <div class="col-6 mb-2">
                    <strong>PIC Tim Kerja:</strong><br>
                    {{ $layananULT->tim_kerja->nama_tim ?? '-' }}
                </div>
            </div>
            @if ($layananULT->dokumen === 'YA')
                <hr>
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <strong>Pemberkasan</strong>
                        <br />
                        <br />
                        <strong>Nama Berkas :</strong>
                        <br />
                        {{ $layananULT->tanda_terima->nama_berkas ?? '-' }}
                        <br />
                        <br />
                        <strong>Jumlah Berkas :</strong>
                        <br />
                        {{ $layananULT->tanda_terima->jumlah_berkas ?? '-' }}
                        <br />
                        <br />
                        <strong>Kelengkapan :</strong>
                        <br />
                        {{ $layananULT->tanda_terima->kelengkapan ?? '-' }}
                    </div>
                
                    <div class="col align-self-center">
                        @if ($layananULT->dokumen === 'YA')
                            <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $layananULT->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                        @else
                            <span class="badge border-0 bg-danger">Tidak Ada</span>
                        @endif
                        <x-button 
                            onclick="window.location.href='{{ route('tanda-terima.download', $layananULT->id) }}'" 
                            class="btn-primary d-block"
                        >
                            <i class="ti ti-download"></i> Unduh Tanda Terima
                        </x-button>
                    </div>
                </div>
                @if ($layananULT->tanda_terima && $layananULT->tanda_terima->kekurangan != null)
                    <div class="mt-3">
                        <strong>Kekurangan Berkas :</strong>
                        <br />
                        <div class="rounded-3 p-3 bg-light">
                            {!! format_text($layananULT->tanda_terima->kekurangan) ?? '-' !!}
                        </div>
                    </div>
                @endif
            @endif
            <hr>
            @if ($layananULT->deskripsi_layanan)
                <div class="mb-3">
                    <strong>Deskripsi Layanan:</strong>
                    <div class="bg-light rounded-3 p-3 mt-1">{!! format_text($layananULT->deskripsi_layanan) !!}</div>
                </div>
            @else 
                <div class="mb-3">
                    <strong>Deskripsi Pengaduan:</strong>
                    <div class="bg-light rounded-3 p-3 mt-1">{!! format_text($layananULT->deskripsi_pengaduan) !!}</div>
                </div>
            @endif
            @if ($layananULT->bukti_tindaklanjut)
                <div class="mb-3">
                    <strong>Bukti Tindak Lanjut:</strong>
                    <div class="mt-1 bg-light rounded-3 p-3">
                        {!! format_text($layananULT->bukti_tindaklanjut) !!}
                        {{-- <a href="{{ asset('storage/' . $layananULT->bukti_tindaklanjut) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-file"></i> Lihat Bukti
                        </a> --}}
                    </div>
                </div>
            @endif
            <div class="text-end">
                @if (auth()->user()->roles->id === 4)
                    <x-button type="button" onclick="window.location.href='{{ route('ult.edit', $layananULT->id) }}'" class="btn-primary">
                        <i class="ti ti-pencil"></i> Edit
                    </x-button>
                @endif
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('ult.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </div>
        <div class="card p-3 align-self-start" style="max-height: 700px; overflow-y: auto;">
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
    </div>
</x-app>