<x-app>
    <x-slot:title>Detail Notulensi Rapat LLDIKTI</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Rapat</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $notulensi_rapat->nama_rapat }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Pemimpin Rapat</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $notulensi_rapat->nama_pemimpin_rapat }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Rapat</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($notulensi_rapat->tanggal_rapat)->translatedFormat('l, d F Y') }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Rapat</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($notulensi_rapat->tanggal_rapat)->translatedFormat('H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Perserta Rapat</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($notulensi_rapat->peserta_rapat) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Deskripsi</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        {!! format_text($notulensi_rapat->deskripsi) ?? '-' !!}
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;" colspan="3">File Dokumentasi Rapat</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <div style="max-height: 500px; overflow-y: auto;">
                            @if($notulensi_rapat->fileDokumentasiRapat->isEmpty())
                                -
                            @else
                                <div class="row g-3">
                                    @foreach ($notulensi_rapat->fileDokumentasiRapat as $index => $file)
                                        @php
                                            $fileExtension = strtolower(pathinfo($file->nama_file, PATHINFO_EXTENSION));
                                            $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            $isVideo = in_array($fileExtension, ['mp4', 'webm', 'ogg']);
                                        @endphp
                                        
                                        @if($isImage)
                                            <div class="col-md-3">
                                                <div class="card border shadow-sm">
                                                    <div class="position-relative" style="padding-top: 75%; background: #f8f9fa;">
                                                        <img 
                                                            data-src="{{ route('notulensi-rapat.fileDokumentasi', $file->id) }}" 
                                                            alt="{{ $file->nama_file }}"
                                                            class="lazy-load position-absolute top-0 start-0 w-100 h-100 rounded"
                                                            style="object-fit: cover; cursor: pointer; opacity: 0; transition: opacity 0.3s;"
                                                            onclick="openImageModal(@js(route('notulensi-rapat.fileDokumentasi', $file->id)), @js($file->nama_file))"
                                                        >
                                                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center loading-spinner">
                                                            <div class="spinner-border text-primary" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-2">
                                                        <small class="text-muted d-block text-truncate" title="{{ $file->nama_file }}">
                                                            <i class="ti ti-file-image me-1"></i>{{ $file->nama_file }}
                                                        </small>
                                                        <small class="text-muted">{{ number_format($file->ukuran_file / 1024, 2) }} KB</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($isVideo)
                                            <div class="col-md-3">
                                                <div class="card border shadow-sm">
                                                    <video 
                                                        class="w-100 rounded" 
                                                        controls 
                                                        preload="metadata"
                                                        style="max-height: 300px; object-fit: cover;"
                                                    >
                                                        <source src="{{ route('notulensi-rapat.fileDokumentasi', $file->id) }}#t=0.1" type="video/{{ $fileExtension }}">
                                                        Browser Anda tidak mendukung video tag.
                                                    </video>
                                                    <div class="card-body p-2">
                                                        <small class="text-muted d-block text-truncate" title="{{ $file->nama_file }}">
                                                            <i class="ti ti-video me-1"></i>{{ $file->nama_file }}
                                                        </small>
                                                        <small class="text-muted">{{ number_format($file->ukuran_file / 1024, 2) }} KB</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;" colspan="3">File Rapat</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <div style="max-height: 600px; overflow-y: auto;">
                            @if($notulensi_rapat->fileRapat->isEmpty())
                                -
                            @else
                                <div class="row g-3">
                                    @foreach ($notulensi_rapat->fileRapat as $file)
                                        @php
                                            $fileExtension = strtolower(pathinfo($file->nama_file, PATHINFO_EXTENSION));
                                            $isPdf = $fileExtension === 'pdf';
                                        @endphp
                                        
                                        <div class="col-md-3">
                                            <div class="card border shadow-sm">
                                                @if($isPdf)
                                                    <div class="position-relative" style="height: 300px; background: #f8f9fa;">
                                                        <iframe 
                                                            data-src="{{ route('notulensi-rapat.fileRapat', $file->id) }}#toolbar=0&navpanes=0&scrollbar=0"
                                                            class="lazy-pdf w-100 h-100 border-0 rounded-top"
                                                            style="opacity: 0; transition: opacity 0.3s;"
                                                            loading="lazy"
                                                        ></iframe>
                                                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center loading-spinner-pdf" style="background: #f8f9fa;">
                                                            <div class="spinner-border text-primary mb-2" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <small class="text-muted">Loading PDF preview...</small>
                                                        </div>
                                                        {{-- Preview placeholder dengan icon PDF besar --}}
                                                        <div class="pdf-placeholder position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: {{ $setting->theme_color }}; cursor: pointer;" onclick="openPdfModal(@js(route('notulensi-rapat.fileRapat', $file->id)), @js($file->nama_file))">
                                                            <i class="ti ti-file-text" style="font-size: 80px; color: white; opacity: 0.9;"></i>
                                                            <span class="text-white mt-2 fw-bold">PDF Document</span>
                                                            <small class="text-white opacity-75">Click to view</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="card-body text-center py-5" style="background: #f8f9fa;">
                                                        <i class="ti ti-file-document" style="font-size: 60px; color: #6c757d;"></i>
                                                        <p class="text-muted mt-2 mb-0">{{ strtoupper($fileExtension) }} File</p>
                                                    </div>
                                                @endif
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div class="flex-grow-1 me-2">
                                                            <small class="text-muted d-block text-truncate fw-bold" title="{{ $file->nama_file }}">
                                                                <i class="ti ti-file-text me-1"></i>{{ $file->nama_file }}
                                                            </small>
                                                            <small class="text-muted">{{ number_format($file->ukuran_file / 1024, 2) }} KB</small>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        @if($isPdf)
                                                            <button onclick="openPdfModal(@js(route('notulensi-rapat.fileRapat', $file->id)), @js($file->nama_file))" class="btn btn-sm btn-primary flex-grow-1">
                                                                <i class="ti ti-eye me-1"></i>View
                                                            </button>
                                                        @endif
                                                        <a href="{{ route('notulensi-rapat.fileRapat', $file->id) }}" download="{{ $file->nama_file }}" class="btn btn-sm btn-success flex-grow-1">
                                                            <i class="ti ti-download me-1"></i>Download
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
            <x-button-control-show 
                :item="$notulensi_rapat"
                accessName="manage-notulensi-rapat"
                prefixRoute="notulensi-rapat"
            />
        </div>
    </div>

    {{-- Modal untuk view gambar full size --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1050;"></button>
                    <img id="modalImage" src="" alt="" class="img-fluid w-100 rounded">
                    <div class="text-center mt-2">
                        <small class="text-white" id="modalImageName"></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal untuk view PDF full size --}}
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalTitle">
                        <i class="ti ti-file-text me-2"></i>PDF Viewer
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="modalPdf" src="" class="w-100 h-100 border-0" style="min-height: 80vh;"></iframe>
                </div>
                <div class="modal-footer">
                    <small class="text-muted me-auto" id="pdfModalFileName"></small>
                    <a id="pdfDownloadBtn" href="" download class="btn btn-success">
                        <i class="ti ti-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Lazy loading untuk gambar
            const lazyImages = document.querySelectorAll('img.lazy-load');
            
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const spinner = img.parentElement.querySelector('.loading-spinner');
                        
                        img.src = img.dataset.src;
                        img.onload = function() {
                            img.style.opacity = '1';
                            if (spinner) spinner.remove();
                        };
                        img.onerror = function() {
                            if (spinner) spinner.innerHTML = '<div class="text-danger"><i class="ti ti-alert-circle"></i> Error loading image</div>';
                        };
                        
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px'
            });

            lazyImages.forEach(img => imageObserver.observe(img));

            // Lazy loading untuk PDF preview
            const lazyPdfs = document.querySelectorAll('iframe.lazy-pdf');
            
            const pdfObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const iframe = entry.target;
                        const spinner = iframe.parentElement.querySelector('.loading-spinner-pdf');
                        const placeholder = iframe.parentElement.querySelector('.pdf-placeholder');
                        
                        // Load PDF preview
                        iframe.src = iframe.dataset.src;
                        
                        iframe.onload = function() {
                            setTimeout(() => {
                                iframe.style.opacity = '1';
                                if (spinner) spinner.remove();
                                if (placeholder) placeholder.remove();
                            }, 500);
                        };
                        
                        observer.unobserve(iframe);
                    }
                });
            }, {
                rootMargin: '100px' // Load lebih awal untuk PDF
            });

            lazyPdfs.forEach(pdf => pdfObserver.observe(pdf));
        });

        function openImageModal(imageSrc, imageName) {
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalImageName').textContent = imageName;
            modal.show();
        }

        function openPdfModal(pdfSrc, pdfName) {
            const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
            document.getElementById('modalPdf').src = pdfSrc;
            document.getElementById('pdfModalFileName').textContent = pdfName;
            document.getElementById('pdfDownloadBtn').href = pdfSrc;
            document.getElementById('pdfDownloadBtn').download = pdfName;
            modal.show();
        }
    </script>
</x-app>