@props([
    'id' => '#',                // Modal ID (required)
    'title' => 'Modal Title',   // Modal title
    'backdrop' => 'static',     // Backdrop behavior ('static' or true/false)
    'isDelete' => false,        // Is this a delete confirmation modal?
    'justShow' => false,        // Just show information without form submission
    'isImport' => false,        // Is this an import modal?

    // Import
    'template_link_zip' => '',  // Link to ZIP template for import
    'template_link' => '',      // Link to Excel template for import

    // Form
    'action' => '#',            // Form action route
    'method' => 'POST',         // Form method (POST/PUT/DELETE)

    // Button
    'confirmButtonText' => 'Ya, Lanjutkan', // Confirm button text
    'cancelButtonText' => 'Batal',   // Cancel button text
])

<div class="modal fade" id="{{ $id }}" data-bs-backdrop="{{ $backdrop }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="ps-2">
            @csrf
            @method($method)
            
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h1 class="modal-title fs-5 d-flex align-items-center" id="{{ $id }}Label">
                        <i class="ti ti-alert-circle text-primary me-2"></i>
                        <span class="text-uppercase">
                            @if ($isDelete)
                                Konfirmasi Hapus Data
                            @else
                                {{ $title }}
                            @endif
                        </span>
                    </h1>
                    @if ($justShow)
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    @endif
                </div>
                <div class="modal-body">
                    @if($isDelete)
                        <div>
                            <span>
                                Apakah Anda yakin ingin melanjutkan?
                            </span>
                            <div class="alert alert-info mt-3" style="font-size: 0.9rem;">
                                <i class="ti ti-alert-triangle me-1"></i>
                                Data yang telah dihapus tidak dapat dikembalikan.
                            </div>
                        </div>
                    @endif
                    {{ $slot }}
                </div>
                
                @if(!$justShow)
                    <div class="modal-footer d-flex justify-content-between">
                        <x-button type="button" class="btn-danger" data-bs-dismiss="modal">
                            <i class="ti ti-x me-1"></i>
                            {{ $cancelButtonText }}
                        </x-button>

                        @if ($isImport)
                            <x-button type="submit" id="ImportButton" class="btn-primary" component_type="loading"> 
                                <i class="ti ti-upload me-1"></i>
                                Import
                            </x-button>
                        @else
                            <x-button type="submit" class="btn-primary" component_type="loading"> 
                                <i class="ti ti-check me-1"></i>
                                {{ $confirmButtonText }}
                            </x-button>
                        @endif
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>

@if ($isImport)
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
                            // Berhasil: simpan message dan reload
                            try {
                                const json = JSON.parse(xhr.responseText);
                                if (json.success && json.message) {
                                    // Simpan success message ke sessionStorage
                                    sessionStorage.setItem('flash_success', json.message);
                                }
                            } catch(e) {
                                // Jika bukan JSON, anggap sukses
                                sessionStorage.setItem('flash_success', 'Data berhasil diproses');
                            }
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
@endif