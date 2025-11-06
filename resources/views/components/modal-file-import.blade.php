@props([
    'action' => '#',
    'id' => 'modalFileImport',
    'title' => 'Import Data',
    'note' => '',
    'accept' => '',
    'label' => 'Pilih file Excel/CSV',
    'template_link_zip' => '',
    'template_link' => ''
])
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="{{ $id }}Label">{{ $title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-column gap-2 mb-3">
                        <label for="fileImportInput" class="form-label">Masukkan file {{ $accept }}<span class="text-danger">*</span></label>
                        <input type="file" name="file" id="fileImportInput" class="form-control @error('file') is-invalid @enderror" accept="{{ $accept }}" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="progress" id="progress" style="display: none;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div id="importErrorBox" class="alert alert-danger d-none mt-2" style="max-height: 300px; overflow-y: auto;">
                            <div class="d-flex align-items-start">
                                <i class="ti ti-alert-circle fs-5 me-2 flex-shrink-0"></i>
                                <div class="flex-grow-1" id="importErrorContent"></div>
                            </div>
                        </div>
                        <span>
                            Untuk mengimpor data, pastikan value data sesuai dan tidak salah, pastikan file yang diunggah sesuai dengan format yang telah ditentukan.
                            <br />
                            <span class="text-danger">Jika ada kesalahan selama upload, terdapat ketidakcocokan dengan data.</span>
                            @if ($note)
                                <br>
                                <span class="text-danger">{{ $note }}</span>
                            @endif
                            <br>
                            @if($template_link_zip)
                                <a href="{{ $template_link_zip }}" class="btn btn-outline-primary p-2 mt-3" download>
                                    <i class="ti ti-file-download me-2"></i>
                                    Download Template ZIP
                                </a>
                            @endif
                            <a href="{{ $template_link }}" class="btn btn-outline-primary p-2 mt-3" download>
                                <i class="ti ti-file-download me-2"></i>
                                Download Template Excel
                            </a>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <x-button 
                        type="submit" 
                        id="ImportButton"
                        class="btn-primary"
                        component_type="loading"
                    >
                        <i class="ti ti-upload me-1"></i>
                        Import
                    </x-button>
                    <x-button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="ti ti-x me-1"></i>
                        Batal
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('{{ $id }}');
        if (!container) return;
        const form = container.querySelector('form');
        const importBtn = document.getElementById('ImportButton');
        const fileInput = document.getElementById('fileImportInput');
        const progressBarContainer = document.getElementById('progress');
        const progressBar = progressBarContainer ? progressBarContainer.querySelector('.progress-bar') : null;
        const errorBox = document.getElementById('importErrorBox');
        const errorContent = document.getElementById('importErrorContent');

        function showError(msg){
            if(!errorBox || !errorContent) return; 
            errorBox.classList.remove('d-none');
            errorContent.innerHTML = msg;
        }
        function clearError(){ 
            if(errorBox){ 
                errorBox.classList.add('d-none'); 
            }
            if(errorContent){ 
                errorContent.innerHTML=''; 
            } 
        }
        function resetUI(){
            importBtn.disabled = false;
            importBtn.innerHTML = 'Import';
            if(progressBarContainer){ progressBarContainer.style.display='none'; }
        }

        if (form && importBtn && fileInput && progressBarContainer && progressBar) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearError();
                if (!fileInput.files.length) { showError('Silakan pilih file terlebih dahulu.'); return; }
                importBtn.disabled = true;
                importBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengupload...';
                progressBarContainer.style.display = 'block';
                progressBar.style.width = '0%';
                progressBar.textContent = '0%';

                const xhr = new XMLHttpRequest();
                const formData = new FormData(form);
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.upload.onprogress = function (e) {
                    if (e.lengthComputable) {
                        const percent = Math.round((e.loaded / e.total) * 100);
                        progressBar.style.width = percent + '%';
                        progressBar.textContent = percent + '%';
                    }
                };
                xhr.onload = function () {
                    progressBar.style.width = '100%';
                    progressBar.textContent = '100%';
                    if (xhr.status >= 200 && xhr.status < 300) {
                        // Berhasil: reload untuk tampilkan flash message
                        window.location.reload();
                    } else {
                        let msg = 'Upload gagal.';
                        try {
                            const json = JSON.parse(xhr.responseText);
                            
                            // Build error message
                            if (json.message) {
                                msg = '<strong>' + json.message + '</strong>';
                            }
                            
                            if (json.errors && json.errors.length > 0) {
                                // Errors adalah array
                                msg += '<div class="mt-2">';
                                    msg += '<p class="mb-2 small text-muted">Ditemukan ' + json.errors.length + ' error:</p>';
                                    msg += '<div class="d-flex flex-column" style="line-height: 1.6; font-size: 0.9rem;">';
                                        json.errors.forEach(error => {
                                            msg += '<div class="mb-1">' + error + '</div>';
                                        });
                                    msg += '</div>';
                                msg += '</div>';
                            } else if (json.errors && typeof json.errors === 'object') {
                                // Fallback untuk format object
                                msg += '<br>' + Object.values(json.errors).map(a => Array.isArray(a) ? a.join('<br>') : a).join('<br>');
                            }
                        } catch(_) {
                            // Jika bukan JSON, pakai raw response
                            msg = '<strong>Error:</strong><br>' + (xhr.responseText || 'Terjadi kesalahan tidak dikenal.');
                        }
                        showError(msg);
                        resetUI();
                    }
                };
                xhr.onerror = function () {
                    showError('Terjadi kesalahan jaringan.');
                    resetUI();
                };
                xhr.send(formData);
            });
        }
    });
</script>
