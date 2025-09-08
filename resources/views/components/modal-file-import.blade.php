@props([
    'action' => '#',
    'id' => 'modalFileImport',
    'title' => 'Import Data',
    'note' => '',
    'accept' => '.xlsx,.xls,.csv',
    'label' => 'Pilih file Excel/CSV',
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
                        <input type="file" name="file" id="fileImportInput" class="form-control @error('file') is-invalid @enderror" accept="{{ $accept }}">
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="progress" id="progress" style="display: none;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <span>
                            Untuk mengimpor data, pastikan file yang diunggah sesuai dengan format yang telah ditentukan.
                            <br />
                            <span class="text-danger">Jika ada kesalahan selama upload, terdapat ketidakcocokan dengan data.</span>
                            @if ($note)
                                <br>
                                <span class="text-danger">{{ $note }}</span>
                            @endif
                            <br>
                            <a href="{{ $template_link }}" class="btn btn-outline-primary p-2 mt-3" download>
                                <i class="ti ti-file-download me-2"></i>
                                Download Template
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
                        Import
                    </x-button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#{{ $id }} form');
        const importBtn = document.getElementById('ImportButton');
        const fileInput = document.getElementById('fileImportInput');
        const progressBarContainer = document.getElementById('progress');
        const progressBar = progressBarContainer ? progressBarContainer.querySelector('.progress-bar') : null;

        if (form && importBtn && fileInput && progressBarContainer && progressBar) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                importBtn.disabled = true;
                importBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengupload...';
                progressBarContainer.style.display = 'block';
                progressBar.style.width = '0%';
                progressBar.textContent = '0%';

                // Upload dengan AJAX agar bisa update progress
                const xhr = new XMLHttpRequest();
                const formData = new FormData(form);
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.upload.onprogress = function (e) {
                    if (e.lengthComputable) {
                        const percent = Math.round((e.loaded / e.total) * 100);
                        progressBar.style.width = percent + '%';
                        progressBar.textContent = percent + '%';
                    }
                };
                xhr.onload = function () {
                    importBtn.disabled = false;
                    importBtn.innerHTML = 'Import';
                    progressBar.style.width = '100%';
                    progressBar.textContent = '100%';
                    if (xhr.status === 200) {
                        window.location.reload();
                    } else {
                        console.error('Upload error:', xhr.responseText);
                        alert('Upload gagal!');
                        progressBarContainer.style.display = 'none';
                    }
                };
                xhr.onerror = function () {
                    importBtn.disabled = false;
                    importBtn.innerHTML = 'Import';
                    alert('Terjadi kesalahan jaringan!');
                    progressBarContainer.style.display = 'none';
                };
                xhr.send(formData);
            });
        }
    });
</script>
