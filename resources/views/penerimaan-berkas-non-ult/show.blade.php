<x-app>
    <x-slot:title>Detail Berkas Non ULT</x-slot:title>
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
    
    <!-- Card Simple Timeline - 4 Tahap -->
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header text-white" style="background: {{ $themeColor }};">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h5 class="mb-0"><i class="ti ti-timeline fs-5 me-2"></i>Timeline Penerimaan Berkas</h5>
                @php
                    $currentStep = 1;
                    if ($berkasNonULT->tanggal_diterima) $currentStep = 2;
                    if ($berkasNonULT->tanda_tangan_pegawai) $currentStep = 3;
                @endphp
            </div>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="timeline-horizontal position-relative" style="padding: 20px 0;">
                        
                        <!-- Step 1: Berkas Diterima -->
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
                                <h6 class="fw-bold mb-2">Berkas Diterima Oleh <br /> {{ $berkasNonULT->namaPenerimaBerkas->nama_penerima ?? '-' }}</h6>
                                <small class="text-muted d-block">
                                    <i class="ti ti-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($berkasNonULT->created_at)->translatedFormat('d M Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="ti ti-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($berkasNonULT->created_at)->format('H:i') }} WIB
                                </small>
                            </div>
                        </div>

                        <!-- Connector Line 1-2 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(12.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite;"></div>
                            @endif
                        </div>

                        <!-- Step 2: Tanda Terima Diterima -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-file-invoice text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima)
                                    <div class="step-badge badge bg-success mb-2">
                                        <i class="ti ti-check"></i> Selesai
                                    </div>
                                    <h6 class="fw-bold mb-2">Berkas Diterima Oleh <br /> {{ $berkasNonULT->tujuanPenerimaBerkas->tujuan_penerima }}</h6>
                                    <small class="text-muted d-block">
                                        <i class="ti ti-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima)->translatedFormat('d M Y') }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="ti ti-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima)->format('H:i') }} WIB
                                    </small>
                                @else
                                    <div class="step-badge badge bg-secondary mb-2">
                                        <i class="ti ti-clock"></i> Menunggu
                                    </div>
                                    <h6 class="fw-bold mb-2 text-muted">Yang Bersangkutan</h6>
                                    <small class="text-muted d-block">Belum diterima</small>
                                @endif
                            </div>
                        </div>

                        <!-- Connector Line 2-3 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(37.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite 0.5s;"></div>
                            @endif
                        </div>

                        <!-- Step 3: Diterima Pegawai -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-signature text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai)
                                    <div class="step-badge badge bg-success mb-2">
                                        <i class="ti ti-check"></i> Selesai
                                    </div>
                                    <h6 class="fw-bold mb-2">Telah Ditandatangani Oleh <br /> {{ $berkasNonULT->tujuanPenerimaBerkas->tujuan_penerima }}</h6>
                                    @if($berkasNonULT->tanggal_diterima_pegawai)
                                        <small class="text-muted d-block">
                                            <i class="ti ti-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima_pegawai)->translatedFormat('d M Y') }}
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="ti ti-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima_pegawai)->format('H:i') }} WIB
                                        </small>
                                    @else
                                        <small class="text-muted d-block">Sudah ditandatangani</small>
                                    @endif
                                @else
                                    <div class="step-badge badge bg-secondary mb-2">
                                        <i class="ti ti-clock"></i> Menunggu
                                    </div>
                                    <h6 class="fw-bold mb-2 text-muted">Penerima Berkas</h6>
                                    <small class="text-muted d-block">Belum ditandatangani</small>
                                @endif
                            </div>
                        </div>

                        <!-- Connector Line 3-4 -->
                        <div class="connector-line" style="position: absolute; top: 50px; left: calc(62.5% + 40px); width: calc(25% - 80px); height: 4px; 
                             background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai ? $themeColor : '#e9ecef' }}; 
                             z-index: 1; transition: all 0.5s ease;">
                            @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai)
                                <div class="pulse-dot" style="position: absolute; width: 10px; height: 10px; background: {{ $themeColor }}; 
                                     border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                     animation: pulse 2s ease-in-out infinite 1s;"></div>
                            @endif
                        </div>

                        <!-- Step 4: Selesai -->
                        <div class="timeline-step text-center text-md-center">
                            <div class="step-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow" 
                                 style="width: 80px; height: 80px; border-radius: 50%; 
                                 background: {{ $berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai ? $themeColor : 'linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)' }};
                                 border: 4px solid white; transition: all 0.3s ease;">
                                <i class="ti ti-check text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="step-content">
                                @if($berkasNonULT->created_at && $berkasNonULT->tanggal_diterima && $berkasNonULT->tanda_tangan_pegawai)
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
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Penerima</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->namaPenerimaBerkas->nama_penerima ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Surat Masuk</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($berkasNonULT->tanggal_surat_masuk)->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Pengirim</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->nama_pengirim }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tujuan Penerima</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->tujuanPenerimaBerkas->tujuan_penerima ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Asal Pengirim</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->asal_pengirim ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Tanda Tangan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if(!empty($berkasNonULT->tanda_tangan))
                            @php
                                $signature = $berkasNonULT->tanda_tangan;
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
                <tr>
                    <td class="fw-bold border-bottom-0 text-uppercase" style="width: 200px;">Pemberkasan</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Status Penerimaan Berkas</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($berkasNonULT->status_penerimaan_berkas == "Sudah Diterima")
                            <span class="badge bg-secondary"><i class="ti ti-circle-dashed-check me-1"></i> Sudah Diterima</span>
                        @else
                            <span class="badge bg-secondary"><i class="ti ti-circle-dashed-x me-1"></i> Belum Diterima</span>
                        @endif
                    </td>
                </tr>
                @if ($berkasNonULT->tanggal_diterima)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Tanggal Berkas Diterima</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima)->translatedFormat('d F Y, H:i') }} WIB
                        </td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 200px;">Tanda Tangan Pegawai YBS</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if(!empty($berkasNonULT->tanda_tangan_pegawai))
                            @php
                                $signature = $berkasNonULT->tanda_tangan_pegawai;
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
                @if ($berkasNonULT->tanggal_diterima_pegawai)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Tanggal Berkas Diterima Pegawai YBS</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            {{ \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima_pegawai)->translatedFormat('d F Y, H:i') }} WIB
                        </td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Berkas</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->nama_berkas ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Penerima Berkas</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $berkasNonULT->nama_penerima_berkas ?? '-' }}</td>
                </tr>
            </table>
            <x-button-control-show 
                :item="$berkasNonULT"
                accessName="manage-penerimaan-berkas-non-ult"
                prefixRoute="penerimaan-berkas-non-ult"
            />
        </div>
    </div>
</x-app>
