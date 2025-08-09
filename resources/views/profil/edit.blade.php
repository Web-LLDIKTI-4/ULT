<x-app-layout>
    <x-slot:title>Profil Instansi</x-slot:title>
    <x-slot:breadcrumb>Ubah</x-slot:breadcrumb>

    <div class="card">
        <div class="card-body">
            {{-- Judul form --}}
            <x-form-title>
                <i class="ti ti-edit fs-5 me-2"></i> Ubah Halaman Dashboard Login
            </x-form-title>

            {{-- Form ubah data --}}
            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-xl-7 pe-xl-5">
                        {{-- Nama Aplikasi --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Aplikasi <span class="text-danger">*</span></label>
                            <input type="text" name="nama_aplikasi" class="form-control @error('nama_aplikasi') is-invalid @enderror" value="{{ old('nama_aplikasi', $profil->nama_aplikasi) }}" autocomplete="off">
                            @error('nama_aplikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kepanjangan Nama Aplikasi --}}
                        <div class="mb-3">
                            <label class="form-label">Kepanjangan Nama Aplikasi <span class="text-danger">*</span></label>
                            <textarea name="kepanjangan_aplikasi" rows="2" class="form-control @error('kepanjangan_aplikasi') is-invalid @enderror" autocomplete="off">{{ old('kepanjangan_aplikasi', $profil->kepanjangan_aplikasi) }}</textarea>
                            @error('kepanjangan_aplikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Copyright --}}
                        <div class="mb-3">
                            <label class="form-label">Copyright <span class="text-danger">*</span></label>
                            <input type="text" name="nama_copyright" class="form-control @error('nama_copyright') is-invalid @enderror" value="{{ old('nama_copyright', $profil->nama_copyright) }}" autocomplete="off">
                            @error('nama_copyright')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-xl-5">
                        {{-- Logo Instansi --}}
                        <div class="mb-4">
                            <label class="form-label">Logo Instansi</label>
                            <input type="file" accept=".jpg,.jpeg,.png" name="logo_instansi" class="form-control @error('logo_instansi') is-invalid @enderror" onchange="previewImage(event, 'previewLogoInstansi')">
                            @error('logo_instansi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            {{-- Checkbox hapus logo --}}
                            @if($profil->logo_instansi)
                            <div class="flex items-center mt-2">
                                <input type="checkbox" id="hapusLogoInstansi" name="hapus_logo_instansi" value="1" 
                                       class="rounded border-gray-300 text-indigo-600">
                                <label for="hapusLogoInstansi" class="ml-2 text-sm text-gray-600">
                                    Hapus logo instansi (gunakan logo default)
                                </label>
                            </div>
                            @endif
                            
                            <div class="mt-3">
                                @php
                                    $previewInstansiPath = safe_image_url($profil->logo_instansi, 'logo', 'images/logo.png');
                                @endphp
                                <img id="previewLogoInstansi" src="{{ $previewInstansiPath }}" class="img-thumbnail rounded-4 shadow-sm" width="180" alt="Logo Instansi">
                            </div>
                            <div class="form-text text-primary mt-3 mb-0">
                                <div class="badge fw-medium bg-primary-subtle text-primary">Keterangan :</div>
                                <div>
                                    - Jenis file yang bisa diunggah: jpg, jpeg, png. <br>
                                    - Ukuran maksimal 1 MB.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol aksi --}}
                <x-form-action-buttons>profil</x-form-action-buttons>
            </form>
        </div>
    </div>

    {{-- Script preview gambar --}}
    <script>
        function previewImage(event, idPreview) {
            const input = event.target;
            const preview = document.getElementById(idPreview);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // JavaScript untuk handle hapus logo instansi
        document.addEventListener('DOMContentLoaded', function() {
            const hapusLogoCheckbox = document.getElementById('hapusLogoInstansi');
            const logoInput = document.querySelector('input[name="logo_instansi"]');
            const previewLogo = document.getElementById('previewLogoInstansi');
            
            if (hapusLogoCheckbox) {
                hapusLogoCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        // Reset file input dan preview ke default
                        logoInput.value = '';
                        previewLogo.src = '{{ asset('images/logo.png') }}';
                        
                        // Konfirmasi
                        if (!confirm('Yakin ingin menghapus logo instansi? Logo akan diganti dengan logo default.')) {
                            this.checked = false;
                            // Restore preview
                            previewLogo.src = '{{ safe_image_url($profil->logo_instansi, 'logo', 'images/logo.png') }}';
                        }
                    }
                });
            }
            
            // Jika admin upload logo baru, uncheck hapus logo
            if (logoInput) {
                logoInput.addEventListener('change', function() {
                    if (this.files.length > 0 && hapusLogoCheckbox) {
                        hapusLogoCheckbox.checked = false;
                    }
                });
            }
        });
    </script>
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
