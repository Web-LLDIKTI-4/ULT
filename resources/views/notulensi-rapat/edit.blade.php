<x-app>
    <x-slot:title>Edit Data</x-slot:title>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('notulensi-rapat.update', $notulensi_rapat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="nama_rapat" class="form-label">Nama / Judul Rapat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('nama_rapat')) is-invalid @endif" id="nama_rapat" name="nama_rapat" value="{{ old('nama_rapat', $notulensi_rapat->nama_rapat) }}">
                    @if($errors->has('nama_rapat'))
                        <div class="invalid-feedback">
                            {{ $errors->first('nama_rapat') }}
                        </div>
                    @endif
                </div>
                <div class="mb-3 col">
                    <label for="nama_pemimpin_rapat" class="form-label">Nama Pemimpin Rapat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('nama_pemimpin_rapat')) is-invalid @endif" id="nama_pemimpin_rapat" name="nama_pemimpin_rapat" value="{{ old('nama_pemimpin_rapat', $notulensi_rapat->nama_pemimpin_rapat) }}">
                    @if($errors->has('nama_pemimpin_rapat'))
                        <div class="invalid-feedback">
                            {{ $errors->first('nama_pemimpin_rapat') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <label for="tanggal_rapat" class="form-label">Tanggal Rapat <span class="text-danger">*</span></label>
                <input type="datetime-local" class="form-control @if($errors->has('tanggal_rapat')) is-invalid @endif" id="tanggal_rapat" name="tanggal_rapat" value="{{ old('tanggal_rapat', $notulensi_rapat->tanggal_rapat) }}">
                @if($errors->has('tanggal_rapat'))
                    <div class="invalid-feedback">
                        {{ $errors->first('tanggal_rapat') }}
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="peserta_rapat" class="form-label">Peserta Rapat <span class="text-danger">*</span></label>
                <textarea class="form-control @if($errors->has('peserta_rapat')) is-invalid @endif" id="peserta_rapat" name="peserta_rapat" rows="3">{{ old('peserta_rapat', $notulensi_rapat->peserta_rapat) }}</textarea>
                @if($errors->has('peserta_rapat'))
                    <div class="invalid-feedback">
                        {{ $errors->first('peserta_rapat') }}
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @if($errors->has('deskripsi')) is-invalid @endif" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $notulensi_rapat->deskripsi) }}</textarea>
                @if($errors->has('deskripsi'))
                    <div class="invalid-feedback">
                        {{ $errors->first('deskripsi') }}
                    </div>
                @endif
            </div>

            {{-- File Dokumentasi Rapat Yang Sudah Ada --}}
            @if($notulensi_rapat->fileDokumentasiRapat && $notulensi_rapat->fileDokumentasiRapat->count() > 0)
            <div class="card border-warning mb-3">
                <div class="card-header bg-light-warning">
                    <h6 class="card-title mb-0">
                        <i class="ti ti-file-check me-2"></i>File Dokumentasi Rapat Yang Sudah Ada
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($notulensi_rapat->fileDokumentasiRapat as $file)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="ti ti-file me-2"></i>
                                <a href="{{ Storage::url('dokumentasi_rapat/' . $file->nama_file) }}" target="_blank">
                                    {{ $file->nama_file }}
                                </a>
                                <small class="text-muted ms-2">({{ number_format($file->ukuran_file / 1024, 2) }} KB)</small>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteFile('dokumentasi', {{ $file->id }})">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- File Dokumentasi Rapat Baru --}}
            <div class="card border mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="ti ti-file-upload me-2"></i>Upload File Dokumentasi Rapat Baru
                    </h6>
                </div>
                <div class="card-body">
                    <div id="multiple_file_dokumentasi_wrapper">
                        <div class="file-dokumentasi-group mb-2 d-flex align-items-center gap-2">
                            <input type="file" 
                                class="form-control @error('file_dokumentasi_list.0') is-invalid @enderror" 
                                name="file_dokumentasi_list[]" 
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.mp3,.mp4,.zip">
                            <button type="button" class="btn btn-danger btn-sm d-none remove-file-dokumentasi">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                        @error('file_dokumentasi_list.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="add_file_dokumentasi">
                        <i class="ti ti-plus"></i> Tambah File Dokumentasi
                    </button>
                    <small class="text-muted d-block mt-2">
                        <i class="ti ti-info-circle me-1"></i>Format yang didukung: jpg, jpeg, png, mp4
                    </small>
                    <small class="text-muted d-block mt-2">
                        <i class="ti ti-info-circle me-1"></i>Maximum ukuran: 5 MB per file
                    </small>
                </div>
            </div>

            {{-- File Rapat Yang Sudah Ada --}}
            @if($notulensi_rapat->fileRapat && $notulensi_rapat->fileRapat->count() > 0)
            <div class="card border-warning mb-3">
                <div class="card-header bg-light-warning">
                    <h6 class="card-title mb-0">
                        <i class="ti ti-file-text me-2"></i>File Rapat Yang Sudah Ada
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($notulensi_rapat->fileRapat as $file)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="ti ti-file-text me-2"></i>
                                <a href="{{ Storage::url('file_rapat/' . $file->nama_file) }}" target="_blank">
                                    {{ $file->nama_file }}
                                </a>
                                <small class="text-muted ms-2">({{ number_format($file->ukuran_file / 1024, 2) }} KB)</small>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteFile('rapat', {{ $file->id }})">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- File Rapat Baru --}}
            <div class="card border mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="ti ti-file-text me-2"></i>Upload File Rapat Baru (Notulensi, Agenda, dll)
                    </h6>
                </div>
                <div class="card-body">
                    <div id="multiple_file_rapat_wrapper">
                        <div class="file-rapat-group mb-2 d-flex align-items-center gap-2">
                            <input type="file" 
                                class="form-control @error('file_rapat_list.0') is-invalid @enderror" 
                                name="file_rapat_list[]" 
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.mp3,.mp4,.zip">
                            <button type="button" class="btn btn-danger btn-sm d-none remove-file-rapat">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                        @error('file_rapat_list.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="add_file_rapat">
                        <i class="ti ti-plus"></i> Tambah File Rapat
                    </button>
                    <small class="text-muted d-block mt-2">
                        <i class="ti ti-info-circle me-1"></i>Format yang didukung: pdf
                    </small>
                    <small class="text-muted d-block mt-2">
                        <i class="ti ti-info-circle me-1"></i>Maximum ukuran: 50 MB per file
                    </small>
                </div>
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('notulensi-rapat.index') }}" />
        </form>
    </div>

    {{-- JavaScript untuk Multiple File Upload --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ========================================
            // MULTIPLE FILE UPLOAD - FILE DOKUMENTASI
            // ========================================
            const fileDokumentasiWrapper = document.getElementById('multiple_file_dokumentasi_wrapper');
            const addFileDokumentasiBtn = document.getElementById('add_file_dokumentasi');

            if (addFileDokumentasiBtn && fileDokumentasiWrapper) {
                addFileDokumentasiBtn.addEventListener('click', function () {
                    const originalGroup = fileDokumentasiWrapper.querySelector('.file-dokumentasi-group');
                    if (!originalGroup) return;

                    const newGroup = originalGroup.cloneNode(true);
                    const input = newGroup.querySelector('input[type="file"]');
                    const removeBtn = newGroup.querySelector('.remove-file-dokumentasi');

                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    if (removeBtn) {
                        removeBtn.classList.remove('d-none');
                    }

                    fileDokumentasiWrapper.appendChild(newGroup);
                });

                fileDokumentasiWrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-file-dokumentasi') || 
                        e.target.closest('.remove-file-dokumentasi')) {
                        const group = e.target.closest('.file-dokumentasi-group');
                        const allGroups = fileDokumentasiWrapper.querySelectorAll('.file-dokumentasi-group');
                        
                        // Don't remove if it's the last group
                        if (allGroups.length > 1) {
                            group.remove();
                        }
                    }
                });
            }

            // ========================================
            // MULTIPLE FILE UPLOAD - FILE RAPAT
            // ========================================
            const fileRapatWrapper = document.getElementById('multiple_file_rapat_wrapper');
            const addFileRapatBtn = document.getElementById('add_file_rapat');

            if (addFileRapatBtn && fileRapatWrapper) {
                addFileRapatBtn.addEventListener('click', function () {
                    const originalGroup = fileRapatWrapper.querySelector('.file-rapat-group');
                    if (!originalGroup) return;

                    const newGroup = originalGroup.cloneNode(true);
                    const input = newGroup.querySelector('input[type="file"]');
                    const removeBtn = newGroup.querySelector('.remove-file-rapat');

                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    if (removeBtn) {
                        removeBtn.classList.remove('d-none');
                    }

                    fileRapatWrapper.appendChild(newGroup);
                });

                fileRapatWrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-file-rapat') || 
                        e.target.closest('.remove-file-rapat')) {
                        const group = e.target.closest('.file-rapat-group');
                        const allGroups = fileRapatWrapper.querySelectorAll('.file-rapat-group');
                        
                        // Don't remove if it's the last group
                        if (allGroups.length > 1) {
                            group.remove();
                        }
                    }
                });
            }
        });

        // Function to delete existing file
        function deleteFile(type, fileId) {
            if (!confirm('Apakah Anda yakin ingin menghapus file ini?')) {
                return;
            }

            const url = type === 'dokumentasi' 
                ? `/notulensi-rapat/delete-file-dokumentasi/${fileId}`
                : `/notulensi-rapat/delete-file-rapat/${fileId}`;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Gagal menghapus file: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('Terjadi kesalahan saat menghapus file');
                console.error(error);
            });
        }
    </script>
</x-app>
