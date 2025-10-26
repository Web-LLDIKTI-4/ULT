<x-app>
    <x-slot:title>Detail Penerimaan Berkas ULT</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Jenis Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $penerimaanBerkasULT->jenis_layanan->nama_layanan }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Tamu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $penerimaanBerkasULT->nama }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Asal Tamu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $penerimaanBerkasULT->nama_instansi ?? $penerimaanBerkasULT->asal ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Kategori Tamu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $penerimaanBerkasULT->kategori_tamu->nama_kategori }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Klasifikasi Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($penerimaanBerkasULT->klasifikasi_layanan->isNotEmpty())
                            @foreach($penerimaanBerkasULT->klasifikasi_layanan as $item)
                                <span class="badge bg-primary me-1">{{ $item->nama_klasifikasi }}</span>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Deskripsi Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($penerimaanBerkasULT->deskripsi_layanan) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">PIC Tim Kerja</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($penerimaanBerkasULT->tim_kerja->isNotEmpty())
                            @foreach($penerimaanBerkasULT->tim_kerja as $item)
                                <span class="badge bg-primary me-1">{{ $item->nama_tim }}</span>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold border-bottom-0" style="width: 200px;">Proses Tindak Lanjut</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Status Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($penerimaanBerkasULT->statustindaklanjutid == 1)
                            <span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Sudah Ditindaklanjuti</span>
                        @else
                            <span class="badge bg-danger"><i class="ti ti-circle-dashed-x me-1"></i> Belum Ditindaklanjuti</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Deskripsi Tindak Lanjut</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($penerimaanBerkasULT->deskripsi_tindaklanjut) !!}</td>
                </tr>
                @if ($penerimaanBerkasULT->jenis_layanan->id == 1)
                    <tr>
                        <td class="fw-bold border-bottom-0" style="width: 200px;">Proses Pengaduan</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Deskripsi Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($penerimaanBerkasULT->deskripsi_pengaduan) !!}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Status Pengaduan</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if($penerimaanBerkasULT->statuspengaduanid == 1)
                                <span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Buka</span>
                            @else
                                <span class="badge bg-danger"><i class="ti ti-circle-dashed-x me-1"></i> Tutup</span>
                            @endif
                        </td>
                    </tr>
                    
                    @if ($penerimaanBerkasULT->statuspengaduanid == 2)
                        <tr>
                            <td class="fw-bold" style="width: 300px;">Tanggal Penyelesaian Pengaduan</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_penyelesaian_pengaduan)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold" style="width: 300px;">Rentang Waktu Penyelesaian</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal)->diffInDays($penerimaanBerkasULT->tanggal_penyelesaian_pengaduan) }} hari</td>
                        </tr>
                        <tr>
                            <td class="fw-bold" style="width: 300px;">Bukti Penyelesaian Pengaduan</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                @if($penerimaanBerkasULT->file_penyelesaian_list->isNotEmpty())
                                    @foreach($penerimaanBerkasULT->file_penyelesaian_list as $item)
                                        <a href="{{ asset('storage/' . $item->path_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                            {{ $item->nama_file }}
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-muted">Tidak ada file penyelesaian</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                @endif
                @if ($penerimaanBerkasULT->dokumen == 'YA')
                    <tr>
                        <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Pemberkasan</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Status Penerimaan Berkas</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if($penerimaanBerkasULT->status_penerimaan_berkas == "Sudah Diterima")
                                <span class="badge bg-secondary"><i class="ti ti-circle-dashed-check me-1"></i> Sudah Diterima</span>
                            @else
                                <span class="badge bg-secondary"><i class="ti ti-circle-dashed-x me-1"></i> Belum Diterima</span>
                            @endif
                        </td>
                    </tr>
                    @if ($penerimaanBerkasULT->tanggal_diterima)
                        <tr>
                            <td class="fw-bold" style="width: 300px;">Tanggal Berkas Diterima</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima)->translatedFormat('d F Y, H:i') }} WIB
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Nama Berkas</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $penerimaanBerkasULT->tanda_terima->nama_berkas }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Jumlah Berkas</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $penerimaanBerkasULT->tanda_terima->jumlah_berkas }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Lampiran</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($penerimaanBerkasULT->tanda_terima->lampiran) !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div id="qrCodeContainer{{ $penerimaanBerkasULT->id }}" class="d-flex flex-column align-items-start mt-2">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $penerimaanBerkasULT->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                                <div class="d-flex flex-column flex-md-row align-items-start mt-2 gap-2">
                                    <x-button 
                                        type="button" 
                                        class="btn btn-outline-success col"
                                        onclick="window.open('{{ route('tanda-terima.download', $penerimaanBerkasULT->id) }}', '_blank')"
                                        rel="noopener noreferrer"
                                    >
                                        <i class="ti ti-download me-1"></i>
                                        Unduh Tanda Terima
                                    </x-button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endif
            </table>
            
            <x-button-control-show 
                :item="$penerimaanBerkasULT"
                accessName="manage-penerimaan-berkas-ult"
                prefixRoute="penerimaan-berkas-ult"
            />
        </div>
        <div class="card p-3 align-self-start col col-md-4" style="max-height: 700px; overflow-y: auto;">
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
