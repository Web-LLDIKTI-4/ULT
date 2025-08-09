<x-app-layout>
    <x-slot:title>Profil</x-slot:title>
    <x-slot:breadcrumb>Edit Profil</x-slot:breadcrumb>

    <div class="card">
        <div class="card-body">
            {{-- judul form --}}
            <x-form-title>
                <i class="ti ti-user fs-5 me-2"></i> Edit Profil Saya
            </x-form-title>

            {{-- menampilkan pesan berhasil --}}
            <x-alert></x-alert>
            
            {{-- form edit profil --}}
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-6">
                        {{-- Nama User --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_user" value="{{ old('nama_user', $user->nama_user) }}" class="form-control @error('nama_user') is-invalid @enderror">
                            @error('nama_user')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Username --}}
                        <div class="mb-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control @error('username') is-invalid @enderror">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Foto --}}
                        <div class="mb-3">
                            <label class="form-label">Foto Profil</label>
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept=".jpg,.jpeg,.png" onchange="previewImage(event, 'previewFoto')">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                            
                            {{-- Tombol hapus foto jika ada foto --}}
                            @if($user->foto)
                                <div class="mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapusFoto" value="1">
                                        <label class="form-check-label text-danger" for="hapusFoto">
                                            <i class="ti ti-trash fs-6 me-1"></i> Hapus foto profil
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-6">
                        {{-- Preview Foto --}}
                        <div class="mb-3">
                            <label class="form-label">Preview Foto</label>
                            <div class="text-center">
                                @php
                                    $previewPath = safe_image_url($user->foto, 'foto_user', 'images/avatar.png');
                                @endphp
                                <img id="previewFoto" src="{{ $previewPath }}" class="img-thumbnail rounded-circle shadow-sm" width="150" height="150" style="object-fit: cover;" alt="Foto Profil">
                            </div>
                        </div>

                        {{-- Info Role --}}
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" value="{{ $user->roles->nama ?? 'Tidak ada role' }}" class="form-control" disabled>
                        </div>
                    </div>
                </div>
        
                {{-- action buttons --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard.index') }}" class="btn btn-light">
                        <i class="ti ti-arrow-left fs-5 me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy fs-5 me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script untuk preview gambar --}}
    <script>
        function previewImage(event, previewId) {
            const input = event.target;
            const preview = document.getElementById(previewId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Handle checkbox hapus foto
        document.addEventListener('DOMContentLoaded', function() {
            const hapusFotoCheckbox = document.getElementById('hapusFoto');
            const fotoInput = document.querySelector('input[name="foto"]');
            const previewImg = document.getElementById('previewFoto');
            
            if (hapusFotoCheckbox) {
                hapusFotoCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        // Reset file input dan preview ke default
                        fotoInput.value = '';
                        previewImg.src = '{{ asset('images/avatar.png') }}';
                        
                        // Konfirmasi
                        if (!confirm('Yakin ingin menghapus foto profil? Foto akan diganti dengan gambar default.')) {
                            this.checked = false;
                        }
                    }
                });
            }
            
            // Jika user upload foto baru, uncheck hapus foto
            if (fotoInput) {
                fotoInput.addEventListener('change', function() {
                    if (this.files.length > 0 && hapusFotoCheckbox) {
                        hapusFotoCheckbox.checked = false;
                    }
                });
            }
        });

        // Force refresh avatar setelah form submit berhasil
        @if(session('success'))
            setTimeout(function() {
                // Refresh semua avatar images dengan timestamp baru
                document.querySelectorAll('img.avatar-img').forEach(function(img) {
                    const originalSrc = img.src.split('?')[0]; // Remove existing timestamp
                    img.src = originalSrc + '?t=' + Date.now();
                });
                
                // Force browser untuk refresh halaman jika perlu
                window.location.reload();
            }, 1000);
        @endif
    </script>
</x-app-layout>
