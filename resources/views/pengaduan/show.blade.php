<x-app>
    <x-slot:title>Detail Layanan Informasi</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Platform Layanan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->platform_pengaduan->nama_platform }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Identitas Pelapor</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->identitas_pelapor }}</td>
                </tr>
                @if ($pengaduan->nomor_agenda)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Nomor Agenda</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $pengaduan->nomor_agenda }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 300px;">Asal Pelapor</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->nama_instansi }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Kategori Pelapor</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->kategori_tamu->nama_kategori }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Klasifikasi Layanan</td>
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
                    <td class="fw-bold" style="width: 200px;">PIC Tim Kerja</td>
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
                    <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Proses Tindak Lanjut</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Status Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->statustindaklanjutid == 1)
                            <span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Sudah Ditindaklanjuti</span>
                        @else
                            <span class="badge bg-danger"><i class="ti ti-circle-dashed-x me-1"></i> Belum Ditindaklanjuti</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengaduan->tanggal_tindaklanjut ? \Carbon\Carbon::parse($pengaduan->tanggal_tindaklanjut)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Proses Layanan Informasi</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Status Layanan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->statuspengaduanid == 1)
                            <span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Buka</span>
                        @else
                            <span class="badge bg-warning"><i class="ti ti-circle-dashed-x me-1"></i> Tutup</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Layanan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                </tr>
                @if ($pengaduan->statuspengaduanid == 2)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Tanggal Penyelesaian Layanan Informasi</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_penyelesaian_pengaduan)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Rentang Waktu Penyelesaian</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->diffInDays($pengaduan->tanggal_penyelesaian_pengaduan) }} hari</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 300px;">Deskripsi Layanan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($pengaduan->deskripsi_pengaduan) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Bukti Penyelesaian Layanan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($pengaduan->file_penyelesaian->isNotEmpty())
                            @foreach($pengaduan->file_penyelesaian as $file)
                                <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    {{ $file->nama_file }}
                                </a>
                            @endforeach
                        @else
                            <span class="text-muted">Tidak ada file penyelesaian</span>
                        @endif
                    </td>
                </tr>
            </table>
            <x-button-control-show
                :item="$pengaduan"
                accessName="manage-pengaduan"
                prefixRoute="pengaduan"
            />
        </div>
        <div class="card p-3 align-self-start" style="max-height: 700px; overflow-y: auto;">
            <h5 class="mb-3">Log Aktivitas</h5>
            @if($logs->isEmpty())
                <p class="text-muted">Tidak ada log aktivitas.</p>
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
