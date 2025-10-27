<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('panduan.update', $panduan->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="judul" class="form-label">Judul Panduan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" placeholder="Masukkan Judul Panduan" value="{{ old('judul', $panduan->judul) }}">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="file" class="form-label">Dokumen Panduan <i>(Jika Ada)</i></label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    @if ($panduan->nama_file)
                        <div class="mt-2 p-2 border rounded bg-light">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="ti ti-file-text text-primary fs-4"></i>
                                    <div>
                                        <small class="text-muted d-block">File Sebelumnya:</small>
                                        <a href="{{ asset('storage/dokumen-panduan/' . $panduan->nama_file) }}" 
                                           target="_blank" 
                                           class="text-decoration-none fw-semibold">
                                            {{ $panduan->nama_file }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_file" id="hapus_file" value="1">
                                <label class="form-check-label text-danger" for="hapus_file">
                                    <i class="ti ti-trash me-1"></i>
                                    Hapus file ini
                                </label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div>
                <label for="deskripsi" class="form-label">Deskripsi Panduan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="7" placeholder="Deskripsi Panduan">{{ old('deskripsi', $panduan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="submitPanduanButton"
                    class="btn-primary ms-auto d-block"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('panduan.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>

    @if ($panduan->nama_file)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hapusFileCheckbox = document.getElementById('hapus_file');
            const fileInput = document.getElementById('file');
            
            if (hapusFileCheckbox) {
                hapusFileCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        // Konfirmasi hapus file
                        if (!confirm('Apakah Anda yakin ingin menghapus file ini? File akan dihapus permanen setelah menyimpan.')) {
                            this.checked = false;
                            return;
                        }
                        // Disable file input jika checkbox dicentang
                        fileInput.disabled = true;
                        fileInput.value = '';
                    } else {
                        // Enable file input jika checkbox tidak dicentang
                        fileInput.disabled = false;
                    }
                });
                
                // Jika user upload file baru, uncheck hapus file
                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        hapusFileCheckbox.checked = false;
                        hapusFileCheckbox.disabled = true;
                    } else {
                        hapusFileCheckbox.disabled = false;
                    }
                });
            }
        });
    </script>
    @endif
</x-app>
