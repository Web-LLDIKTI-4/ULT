<x-app>
    <x-slot:title>Detail Berkas Non ULT</x-slot:title>

    <x-alert />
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
