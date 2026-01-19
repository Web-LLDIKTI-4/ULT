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
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header text-white" style="background: {{ $themeColor }};">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h5 class="mb-0"><i class="ti ti-timeline fs-5 me-2"></i>Timeline Penerimaan Berkas</h5>
                @php
                    $currentStep = 1;
                    if ($penerimaanBerkasULT->tanggal_diterima) $currentStep = 2;
                    if ($penerimaanBerkasULT->tanda_tangan_pegawai) $currentStep = 3;
                @endphp
            </div>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="timeline-horizontal position-relative" style="padding: 20px 0;">
                        
                        <!-- Step 1: Berkas Diterima ULT -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $themeColor }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-file-check text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                <div class="step-badge badge bg-success mb-2">
                                    <i class="ti ti-check"></i> Selesai
                                </div>
                                <h6 class="fw-bold mb-2">Berkas Diterima Oleh Petugas ULT <br /> {{ $penerimaanBerkasULT->user->name ?? '-' }}</h6>
                                <small class="text-muted d-block">
                                    <i class="ti ti-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($penerimaanBerkasULT->created_at)->translatedFormat('d M Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="ti ti-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($penerimaanBerkasULT->created_at)->format('H:i') }} WIB
                                </small>
                            </div>
                        </div>

                        <!-- Connector Line 1-2 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(12.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite;"></div>
                            @endif
                        </div>

                        <!-- Step 2: Tanda Terima Diterima -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-file-invoice text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima)
                                    <div class="step-badge badge bg-success mb-2">
                                        <i class="ti ti-check"></i> Selesai
                                    </div>
                                    <h6 class="fw-bold mb-2">Berkas Diterima Oleh <br /> Operator Persuratan ULT</h6>
                                    <small class="text-muted d-block">
                                        <i class="ti ti-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima)->translatedFormat('d M Y') }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="ti ti-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima)->format('H:i') }} WIB
                                    </small>
                                @else
                                    <div class="step-badge badge bg-secondary mb-2">
                                        <i class="ti ti-clock"></i> Menunggu
                                    </div>
                                    <h6 class="fw-bold mb-2 text-muted">Operator Persuratan ULT</h6>
                                    <small class="text-muted d-block">Belum diterima</small>
                                @endif
                            </div>
                        </div>

                        <!-- Connector Line 2-3 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(37.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite 0.5s;"></div>
                            @endif
                        </div>

                        <!-- Step 3: Diterima Pegawai -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-signature text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai)
                                    <div class="step-badge badge bg-success mb-2">
                                        <i class="ti ti-check"></i> Selesai
                                    </div>
                                    <h6 class="fw-bold mb-2">Diterima dan Ditandatangani Oleh <br /> 
                                        @if (!empty($penerimaanBerkasULT->nama_penerima_berkas->tujuan_penerima))
                                            {{ $penerimaanBerkasULT->nama_penerima_berkas->tujuan_penerima }}
                                        @elseif ($penerimaanBerkasULT->namapenerimaid)
                                            {{ $penerimaanBerkasULT->namapenerimaid }}
                                        @else
                                            -
                                        @endif
                                    </h6>
                                    @if($penerimaanBerkasULT->tanggal_diterima_pegawai)
                                        <small class="text-muted d-block">
                                            <i class="ti ti-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima_pegawai)->translatedFormat('d M Y') }}
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="ti ti-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($penerimaanBerkasULT->tanggal_diterima_pegawai)->format('H:i') }} WIB
                                        </small>
                                    @else
                                        <small class="text-muted d-block">Sudah ditandatangani</small>
                                    @endif
                                @else
                                    <div class="step-badge badge bg-secondary mb-2">
                                        <i class="ti ti-clock"></i> Menunggu
                                    </div>
                                    <h6 class="fw-bold mb-2 text-muted">Tujuan Penerima</h6>
                                    <small class="text-muted d-block">Belum Diterima dan Ditandatangani YBS</small>
                                @endif
                            </div>
                        </div>

                        <!-- Connector Line 3-4 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(62.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite 1s;"></div>
                            @endif
                        </div>

                        <!-- Step 4: Selesai -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-check text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($penerimaanBerkasULT->created_at && $penerimaanBerkasULT->tanggal_diterima && $penerimaanBerkasULT->tanda_tangan_pegawai)
                                    <div class="step-badge badge bg-success mb-2">
                                        <i class="ti ti-check"></i> Selesai
                                    </div>
                                    <h6 class="fw-bold mb-2">Selesai</h6>
                                @else
                                    <div class="step-badge badge bg-secondary mb-2">
                                        <i class="ti ti-clock"></i> Menunggu
                                    </div>
                                    <h6 class="fw-bold mb-2 text-muted">Proses Penerimaan Berkas Belum Selesai</h6>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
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
