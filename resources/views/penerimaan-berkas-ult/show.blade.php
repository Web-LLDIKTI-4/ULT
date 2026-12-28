<x-app>
    <x-slot:title>Detail Berkas ULT</x-slot:title>

    <style>
        @keyframes pulse {
            0%, 100% {
                opacity: 0.4;
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.3);
            }
        }
        
        .step-circle {
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        .timeline-step:hover .step-circle {
            transform: scale(1.1) rotate(10deg);
        }
        
        .connector-line {
            transition: all 0.5s ease;
        }
        
        .step-badge {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        /* Desktop & Tablet Layout */
        @media (min-width: 769px) {
            .timeline-horizontal {
                display: flex !important;
                justify-content: space-between;
                align-items: start;
            }
            
            .timeline-step {
                flex: 1;
                position: relative;
                z-index: 2;
            }
            
            .connector-line {
                display: block !important;
            }
        }
        
        /* Mobile Layout - Vertical Timeline */
        @media (max-width: 768px) {
            .timeline-horizontal {
                display: flex;
                flex-direction: column;
                gap: 20px;
                padding-left: 50px !important;
                position: relative;
            }
            
            /* Vertical line on the left */
            .timeline-horizontal::before {
                content: '';
                position: absolute;
                left: 30px;
                top: 30px;
                bottom: 30px;
                width: 3px;
                background: linear-gradient(180deg, var(--theme-color, #667eea) 0%, #e9ecef 100%);
            }
            
            .timeline-step {
                display: flex;
                gap: 15px;
                align-items: start;
                position: relative;
                text-align: left !important;
            }
            
            .timeline-step .step-circle {
                position: absolute;
                left: -19px;
                top: 0;
                width: 60px !important;
                height: 60px !important;
                flex-shrink: 0;
            }
            
            .timeline-step .step-content {
                flex: 1;
                padding-left: 55px;
                text-align: left !important;
            }
            
            .timeline-step .step-content .step-badge,
            .timeline-step .step-content h6,
            .timeline-step .step-content small {
                text-align: left !important;
                /* display: block; */
            }
            
            .connector-line {
                display: none !important;
            }
            
            .timeline-step h6 {
                font-size: 0.9rem !important;
            }
            
            .timeline-step small {
                font-size: 0.75rem !important;
            }
        }
        
        /* Extra small devices */
        @media (max-width: 480px) {
            .timeline-horizontal {
                padding-left: 0px !important;
            }
            
            .timeline-horizontal::before {
                left: 25px;
            }
            
            .timeline-step .step-circle {
                width: 50px !important;
                height: 50px !important;
                left: 0px;
            }
            
            .timeline-step .step-circle i {
                font-size: 1.5rem !important;
            }
            
            .timeline-step .step-content {
                padding-left: 65px;
            }
        }
    </style>

    <x-alert />
    
    @php
        $themeColor = $setting->theme_color ?? '#667eea';
    @endphp
    
    <style>
        :root {
            --theme-color: {{ $themeColor }};
        }
    </style>
    
    <!-- Card Simple Timeline - 3 Tahap -->
    @if ($penerimaanBerkasULT->dokumen == 'YA' && $penerimaanBerkasULT->tanda_terima)
        @php
            $isSuratKeluar = strtolower(str_replace(' ', '-', $penerimaanBerkasULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar';
            $timelineTitle = $isSuratKeluar ? 'Timeline Penerimaan Berkas Surat Keluar' : 'Timeline Penerimaan Berkas Surat Masuk';
            
            $steps = [];
            if ($isSuratKeluar) {
                $steps = [
                    [
                        'icon' => 'ti ti-file-check',
                        'is_completed' => true,
                        'title_completed' => 'Petugas Memproses Berkas',
                        'date' => $penerimaanBerkasULT->created_at,
                    ],
                    [
                        'icon' => 'ti ti-file-invoice',
                        'is_completed' => $penerimaanBerkasULT->signature_tamu || $penerimaanBerkasULT->signature_otomatis_tamu === 'YA',
                        'title_completed' => 'Berkas Diterima Oleh ' . $penerimaanBerkasULT->nama,
                        'title_pending' => 'Yang Bersangkutan',
                        'desc_pending' => 'Belum diterima',
                        'date' => $penerimaanBerkasULT->tanggal_diterima,
                    ],
                    [
                        'icon' => 'ti ti-check',
                        'is_completed' => ($penerimaanBerkasULT->signature_tamu || $penerimaanBerkasULT->signature_otomatis_tamu === 'YA') && ($penerimaanBerkasULT->signature_petugas || $penerimaanBerkasULT->signature_otomatis_petugas === 'YA'),
                        'title_completed' => 'Selesai',
                        'title_pending' => 'Proses Penerimaan Berkas Belum Selesai',
                    ]
                ];
            } else {
                $steps = [
                    [
                        'icon' => 'ti ti-file-check',
                        'is_completed' => true,
                        'title_completed' => 'Berkas Diterima ULT',
                        'date' => $penerimaanBerkasULT->created_at,
                    ],
                    [
                        'icon' => 'ti ti-file-invoice',
                        'is_completed' => !empty($penerimaanBerkasULT->tanggal_diterima),
                        'title_completed' => 'Berkas Diterima Oleh Operator Persuratan ULT',
                        'title_pending' => 'Operator Persuratan ULT',
                        'desc_pending' => 'Belum diterima',
                        'date' => $penerimaanBerkasULT->tanggal_diterima,
                    ],
                    [
                        'icon' => 'ti ti-signature',
                        'is_completed' => !empty($penerimaanBerkasULT->tanggal_diterima) && !empty($penerimaanBerkasULT->tanda_tangan_pegawai),
                        'title_completed' => 'Telah Ditandatangani Oleh ' . ($penerimaanBerkasULT->user->name ?? ''),
                        'title_pending' => 'Penerima Berkas',
                        'desc_pending' => 'Belum ditandatangani',
                        'date' => $penerimaanBerkasULT->tanggal_diterima_pegawai,
                        'fallback_desc' => 'Sudah ditandatangani'
                    ],
                    [
                        'icon' => 'ti ti-check',
                        'is_completed' => !empty($penerimaanBerkasULT->tanggal_diterima) && !empty($penerimaanBerkasULT->tanda_tangan_pegawai),
                        'title_completed' => 'Selesai',
                        'title_pending' => 'Proses Penerimaan Berkas Belum Selesai',
                    ]
                ];
            }
            
            $totalSteps = count($steps);
        @endphp

        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header text-white" style="background: {{ $themeColor }};">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="mb-0">
                        <i class="ti ti-timeline fs-5 me-2"></i>
                        {{ $timelineTitle }}
                    </h5>
                </div>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="timeline-horizontal position-relative" style="padding: 20px 0;">
                            @foreach($steps as $index => $step)
                                <!-- Step {{ $index + 1 }} -->
                                <div class="timeline-step text-center text-md-center">
                                    <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                        style="width: 80px; height: 80px; border-radius: 50%; 
                                        background: {{ $step['is_completed'] ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                        border: 4px solid white; transition: all 0.3s ease;">
                                        <i class="{{ $step['icon'] }} text-white" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="step-content">
                                        @if($step['is_completed'])
                                            <div class="step-badge badge bg-success mb-2">
                                                <i class="ti ti-check"></i> Selesai
                                            </div>
                                            <h6 class="fw-bold mb-2">{{ $step['title_completed'] }}</h6>
                                            @if(!empty($step['date']))
                                                <small class="text-muted d-block">
                                                    <i class="ti ti-calendar me-1"></i>
                                                    {{ \Carbon\Carbon::parse($step['date'])->translatedFormat('d M Y') }}
                                                </small>
                                                <small class="text-muted d-block">
                                                    <i class="ti ti-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($step['date'])->format('H:i') }} WIB
                                                </small>
                                            @elseif(isset($step['fallback_desc']))
                                                <small class="text-muted d-block">{{ $step['fallback_desc'] }}</small>
                                            @endif
                                        @else
                                            <div class="step-badge badge bg-secondary mb-2">
                                                <i class="ti ti-clock"></i> Menunggu
                                            </div>
                                            <h6 class="fw-bold mb-2 text-muted">{{ $step['title_pending'] ?? 'Menunggu' }}</h6>
                                            @if(isset($step['desc_pending']))
                                                <small class="text-muted d-block">{{ $step['desc_pending'] }}</small>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <!-- Connector Line to next step -->
                                @if($index < $totalSteps - 1)
                                    @php
                                        $stepWidth = 100 / $totalSteps;
                                        $centerCurrent = ($index + 0.5) * $stepWidth;
                                        $leftPos = "calc({$centerCurrent}% + 40px)";
                                        $widthPos = "calc({$stepWidth}% - 80px)";
                                        $nextStepCompleted = $steps[$index + 1]['is_completed'];
                                    @endphp
                                    <div class="connector-line" style="position: absolute; top: 50px; left: {{ $leftPos }}; width: {{ $widthPos }}; height: 4px; 
                                        background: {{ $nextStepCompleted ? $themeColor : '#e9ecef' }}; 
                                        z-index: 1; transition: all 0.5s ease;">
                                        @if($nextStepCompleted)
                                            <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                                border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                                animation: pulse 2s ease-in-out infinite {{ $index * 0.5 }}s;"></div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <!-- Card 1: Detail Layanan ULT -->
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
                    <td>
                        {{ $penerimaanBerkasULT->asal ?? '-' }}
                        @if ($penerimaanBerkasULT->kode_pt)
                            <small class="text-muted d-block">Internal PT, kode: {{ $penerimaanBerkasULT->kode_pt }}</small>
                        @endif
                    </td>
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
                        @forelse($penerimaanBerkasULT->klasifikasi_layanan as $item)
                            <span class="badge bg-primary me-1">{{ $item->nama_klasifikasi }}</span>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Standar Pelayanan Publik</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @forelse($penerimaanBerkasULT->standar_pelayanan as $item)
                            <span class="badge bg-info me-1 text-wrap text-start">{{ $item->nama }}</span>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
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
                    <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Proses Tindak Lanjut</td>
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
                        <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Proses Pengaduan</td>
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
                                        <a href="{{ route('penerimaan-berkas-ult.filePenyelesaian', $item->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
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
                        <td class="fw-bold" style="width: 200px;">Tanda Tangan Pegawai YBS</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if(!empty($penerimaanBerkasULT->tanda_tangan_pegawai))
                                @php
                                    $signature = $penerimaanBerkasULT->tanda_tangan_pegawai;
                                    $isValidBase64 = false;
                                    $safeImageSrc = '';
                                    
                                    // Validasi format base64 image yang aman
                                    if (preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,/', $signature)) {
                                        // Extract mime type dan base64 data
                                        preg_match('/data:image\/(\w+);base64,(.*)/', $signature, $matches);
                                        
                                        if (isset($matches[1], $matches[2])) {
                                            $mimeType = $matches[1];
                                            $base64Data = $matches[2];
                                            
                                            // Whitelist mime types yang diizinkan
                                            $allowedMimes = ['png', 'jpeg', 'jpg', 'gif', 'webp'];
                                            
                                            if (in_array(strtolower($mimeType), $allowedMimes)) {
                                                // Validasi base64 string
                                                $decoded = base64_decode($base64Data, true);
                                                
                                                // Cek apakah valid base64 dan bisa di-decode
                                                if ($decoded !== false && base64_encode($decoded) === $base64Data) {
                                                    // Validasi apakah benar-benar image
                                                    try {
                                                        $image = @imagecreatefromstring($decoded);
                                                        if ($image !== false) {
                                                            $isValidBase64 = true;
                                                            // Sanitize: rebuild base64 dengan mime type yang sudah divalidasi
                                                            $safeImageSrc = 'data:image/' . htmlspecialchars($mimeType, ENT_QUOTES, 'UTF-8') . ';base64,' . $base64Data;
                                                            imagedestroy($image);
                                                        }
                                                    } catch (\Exception $e) {
                                                        \Log::warning('Invalid image data in signature: ' . $e->getMessage());
                                                    }
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                
                                @if($isValidBase64)
                                    <div class="signature-container" style="max-width: 300px;">
                                        <img src="{{ $safeImageSrc }}" 
                                            alt="Tanda Tangan Penerima" 
                                            class="img-fluid border rounded p-2"
                                            style="max-height: 150px; width: auto;"
                                            loading="lazy">
                                    </div>
                                @else
                                    <span class="text-muted">
                                        <i class="ti ti-alert-circle me-1"></i>Tanda tangan tidak tersedia atau format tidak valid
                                    </span>
                                @endif
                            @else
                                <span class="text-muted">
                                    <i class="ti ti-circle-x me-1"></i>Belum ada tanda tangan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @if ($penerimaanBerkasULT->tanggal_diterima_pegawai)
                        <tr>
                            <td class="fw-bold" style="width: 300px;">Tanggal Berkas Diterima Pegawai YBS</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima_pegawai)->translatedFormat('d F Y, H:i') }} WIB
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Nama Berkas</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $penerimaanBerkasULT->tanda_terima->nama_berkas }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Nama Penerima Berkas</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if (!empty($penerimaanBerkasULT->nama_penerima_berkas->tujuan_penerima))
                                {{ $penerimaanBerkasULT->nama_penerima_berkas->tujuan_penerima }}
                            @elseif ($penerimaanBerkasULT->namapenerimaid)
                                {{ $penerimaanBerkasULT->namapenerimaid }}
                            @else
                                -
                            @endif
                        </td>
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
                @endif
            </table>
            
            <x-button-control-show 
                :item="$penerimaanBerkasULT"
                accessName="manage-penerimaan-berkas-ult"
                prefixRoute="penerimaan-berkas-ult"
            />
        </div>

        <!-- Card 2: Preview Tanda Terima -->
        @if ($penerimaanBerkasULT->dokumen == 'YA' && $penerimaanBerkasULT->tanda_terima)
            <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col-md-6">
                <div class="card-header bg-transparent border-0 pb-3 d-flex justify-content-between">
                    <h5><i class="ti ti-file-certificate me-2"></i>Preview Tanda Terima (PDF)</h5>
                    <div class="text-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $penerimaanBerkasULT->id)) }}&size=100x100" alt="QR Code" class="mb-3">
                        <br />
                        <small>Scan untuk Download</small>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- PDF Preview Container -->
                    <div class="pdf-preview-container border rounded mb-3" style="background-color: #f8f9fa; position: relative;">
                        <!-- PDF Toolbar -->
                        <div class="pdf-toolbar d-flex justify-content-between align-items-center p-2 border-bottom" style="background-color: #fff;">
                            <small class="text-muted">
                                <i class="ti ti-file-type-pdf me-1"></i>
                                Tanda Terima - {{ $penerimaanBerkasULT->nama }}
                            </small>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary" onclick="refreshPDF()" title="Refresh">
                                    <i class="ti ti-refresh"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="openPDFFullscreen()" title="Fullscreen">
                                    <i class="ti ti-arrows-maximize"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- PDF Embed -->
                        <div class="pdf-embed-wrapper" style="position: relative; height: 600px;">
                            <iframe 
                                id="pdfPreview"
                                src="{{ route('layanan-ult.preview-tanda-terima', $penerimaanBerkasULT->id) }}"
                                style="width: 100%; height: 100%; border: none; display: block;"
                                title="Preview Tanda Terima PDF">
                            </iframe>
                            
                            <!-- Error Overlay (initially hidden) - only shows if PDF fails to load -->
                            <div id="pdfErrorOverlay" class="position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center" style="background-color: rgba(255,255,255,0.95); z-index: 10; display: none;">
                                <div class="text-center">
                                    <i class="ti ti-alert-triangle text-warning" style="font-size: 3rem;"></i>
                                    <div class="mt-2">
                                        <h6 class="text-muted">Preview PDF tidak dapat dimuat</h6>
                                        <p class="small text-muted">Browser Anda mungkin tidak mendukung preview PDF inline.</p>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="window.open('{{ route('layanan-ult.preview-tanda-terima', $penerimaanBerkasULT->id) }}', '_blank')">
                                            <i class="ti ti-external-link me-1"></i>Buka di Tab Baru
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <x-button 
                            type="button" 
                            class="btn btn-primary"
                            onclick="window.open('{{ route('tanda-terima.download', $penerimaanBerkasULT->id) }}', '_blank')"
                        >
                            <i class="ti ti-download me-1"></i>
                            Download PDF
                        </x-button>
                        <x-button 
                            type="button" 
                            class="btn btn-outline-secondary"
                            onclick="document.getElementById('pdfPreview').contentWindow.print();"
                        >
                            <i class="ti ti-printer me-1"></i>
                            Print
                        </x-button>
                        <x-button 
                            type="button" 
                            class="btn btn-outline-info"
                            onclick="window.open('{{ route('layanan-ult.preview-tanda-terima', $penerimaanBerkasULT->id) }}', '_blank');"
                        >
                            <i class="ti ti-external-link me-1"></i>
                            Buka di Tab Baru
                        </x-button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app>
