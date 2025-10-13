<x-app>
    <x-slot:title>Detail Pengaduan</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Platform Pengaduan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->platform_pengaduan->nama_platform }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Identitas Pelapor</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->identitas_pelapor }}</td>
                </tr>
                @if ($pengaduan->nomor_agenda)
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Nomor Agenda</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $pengaduan->nomor_agenda }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Asal / Nama Instansi / Nama PT</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->nama_instansi }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Kategori Tamu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->kategori_tamu->nama_kategori }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Klasifikasi Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->klasifikasi_layanan->isNotEmpty())
                            @foreach($pengaduan->klasifikasi_layanan as $item)
                                <span class="badge bg-primary me-1">{{ $item->nama_klasifikasi }}</span>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">PIC Tim Kerja</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->tim_kerja->isNotEmpty())
                            @foreach($pengaduan->tim_kerja as $item)
                                <span class="badge bg-primary me-1">{{ $item->nama_tim }}</span>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold border-bottom-0" style="width: 200px;">Proses Tindak Lanjut</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Status Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->statustindaklanjutid == 1)
                            <span class="badge bg-success">Sudah Ditindaklanjuti</span>
                        @else
                            <span class="badge bg-danger">Belum Ditindaklanjuti</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->tanggal_tindaklanjut ? \Carbon\Carbon::parse($pengaduan->tanggal_tindaklanjut)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                @if ($pengaduan->bukti_dokumen_tindaklanjut == 'ADA' && $pengaduan->bukti_tindaklanjut->isNotEmpty())
                    <tr>
                        <td class="fw-semibold" style="width: 300px; vertical-align: top;">Bukti Tindak Lanjut</td>
                        <td style="width: 10px; vertical-align: top;">:</td>
                        <td class="d-flex flex-column gap-2">
                            {{-- List all files --}}
                            @foreach ($pengaduan->bukti_tindaklanjut as $file)
                                <x-button 
                                    type="button" 
                                    onclick="window.open('{{ asset('storage/dokumen-bukti-tindaklanjut/' . $file->file_name) }}', '_blank')" 
                                    rel="noopener noreferrer"
                                    class="btn btn-outline-primary"
                                >
                                    Dokumen Bukti Tindak Lanjut {{ $loop->iteration }}
                                </x-button>
                            @endforeach
                        </td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-semibold border-bottom-0" style="width: 200px;">Proses Pengaduan</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Status Pengaduan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->statuspengaduanid == 1)
                            <span class="badge bg-success">Buka</span>
                        @else
                            <span class="badge bg-danger">Tutup</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Pengaduan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                </tr>
                @if ($pengaduan->statuspengaduanid == 2)
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Tanggal Penyelesaian Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_penyelesaian_pengaduan)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Rentang Waktu Penyelesaian</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->diffInDays($pengaduan->tanggal_penyelesaian_pengaduan) }} hari</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Deskripsi Pengaduan</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($pengaduan->deskripsi_pengaduan) !!}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Bukti Penyelesaian Pengaduan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->file_penyelesaian->isNotEmpty())
                            <div class="d-flex flex-column gap-2">
                                @foreach($pengaduan->file_penyelesaian as $file)
                                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        Dokumen Penyelesaian Pengaduan {{ $loop->iteration }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">Tidak ada file penyelesaian</span>
                        @endif
                    </td>
                </tr>
            </table>
            <div class="text-end">
                @if (in_array(auth()->user()->roles->id, [1, 3, 7]))
                    {{-- Show edit button if status is Buka or Ditolak and user is admin --}}
                    <x-button type="button" onclick="window.location.href='{{ route('pengaduan.edit', $pengaduan->id) }}'" class="btn btn-primary">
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
