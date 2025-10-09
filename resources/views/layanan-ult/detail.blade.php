<x-app>
    <x-slot:title>Detail Layanan ULT</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Jenis Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->jenis_layanan->nama_layanan }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Nama Lengkap</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->nama }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Asal / Nama Instansi / Nama PT</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->nama_instansi }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Kategori Tamu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->kategori_tamu->nama_kategori }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Klasifikasi Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->klasifikasi_layanan->nama_klasifikasi }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">PIC Tim Kerja</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $layananULT->tim_kerja->nama_tim }}</td>
                </tr>
                
                @if ($layananULT->jenislayananid == 1)
                    <tr>
                        <td class="fw-semibold border-bottom-0" style="width: 200px;">Proses Pengaduan</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Status Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if($layananULT->statuspengaduanid == 1)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-danger">Tutup</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Tanggal Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ \Carbon\Carbon::parse($layananULT->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                    </tr>
                    @if ($layananULT->statuspengaduanid == 2)
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Tanggal Penyelesaian Pengaduan</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ \Carbon\Carbon::parse($layananULT->tanggal_penyelesaian_pengaduan)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Rentang Waktu Penyelesaian</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ \Carbon\Carbon::parse($layananULT->tanggal_pengaduan)->diffInDays($layananULT->tanggal_penyelesaian_pengaduan) }} hari</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Deskripsi Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($layananULT->deskripsi_pengaduan) !!}</td>
                    </tr>
                    @if ($layananULT->statuspengaduanid == 2)
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Deskripsi Penyelesaian Pengaduan</td>
                            <td style="width: 10px;">:</td>
                            <td>{!! format_text($layananULT->deskripsi_penyelesaian_pengaduan) !!}</td>
                        </tr>
                    @endif
                    @if ($layananULT->statustindaklanjutid == 1)
                        <tr>
                            <td class="fw-semibold border-bottom-0" style="width: 200px;">Proses Tindak Lanjut</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Status Tindak Lanjut</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                @if($layananULT->statustindaklanjutid == 1)
                                    <span class="badge bg-success">Sudah Ditindaklanjuti</span>
                                @else
                                    <span class="badge bg-danger">Belum Ditindaklanjuti</span>
                                @endif
                            </td>
                        </tr>
                        @php
                            $files = $layananULT->bukti_tindaklanjut->where('layananultid', $layananULT->id);
                        @endphp

                        @if ($files->isNotEmpty())
                            <tr>
                                <td class="fw-semibold" style="width: 300px; vertical-align: top;">Bukti Tindak Lanjut</td>
                                <td style="width: 10px; vertical-align: top;">:</td>
                                <td class="d-flex flex-column gap-2">
                                    @foreach ($files as $file)
                                        <x-button 
                                            type="button" 
                                            onclick="window.open('{{ asset('storage/dokumen-bukti-tindaklanjut/' . $file->file_name) }}', '_blank')" 
                                            rel="noopener noreferrer"
                                            class="btn btn-outline-primary"
                                        >
                                            Dokumen Bukti {{ $loop->iteration }}
                                        </x-button>
                                    @endforeach
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Tanggal Tindak Lanjut</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ $layananULT->tanggal_tindaklanjut ? \Carbon\Carbon::parse($layananULT->tanggal_tindaklanjut)->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold" style="width: 300px;">Deskripsi Tindak Lanjut</td>
                            <td style="width: 10px;">:</td>
                            <td>{!! format_text($layananULT->deskripsi_tindaklanjut) !!}</td>
                        </tr>
                    @endif
                @else
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Deskripsi Layanan</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($layananULT->deskripsi_layanan) !!}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Deskripsi Tindak Lanjut</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($layananULT->deskripsi_tindaklanjut) !!}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold" style="width: 300px;">Tanda Terima</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if($layananULT->dokumen == 'TIDAK')
                                <span class="badge bg-danger">{{ $layananULT->dokumen }}</span>
                            @endif
                            <br />
                            @if ($layananULT->dokumen == 'YA' && $layananULT->tanda_terima->layananultid == $layananULT->id)
                                <div id="qrCodeContainer{{ $layananULT->id }}" class="d-flex flex-column align-items-center mt-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $layananULT->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                                    <div class="d-flex flex-column flex-md-row align-items-center mt-2 gap-2">
                                        <x-button 
                                            type="button" 
                                            class="btn btn-outline-secondary col"
                                            onclick="window.open('{{ route('layanan-ult.qrcode.show', $layananULT->id) }}', '_blank')"
                                            rel="noopener noreferrer"
                                        >
                                            <i class="ti ti-qrcode me-1"></i>
                                            Lihat QR Code
                                        </x-button>
                                        <x-button 
                                            type="button" 
                                            class="btn btn-outline-success col"
                                            onclick="window.open('{{ route('tanda-terima.download', $layananULT->id) }}', '_blank')"
                                            rel="noopener noreferrer"
                                        >
                                            <i class="ti ti-download me-1"></i>
                                            Unduh Tanda Terima
                                        </x-button>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endif
            </table>
            <div class="text-end">
                @if (in_array(auth()->user()->roles->id, [1, 4, 7]))
                    <x-button type="button" onclick="window.location.href='{{ route('ult.edit', $layananULT->id) }}'" class="btn btn-primary">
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
