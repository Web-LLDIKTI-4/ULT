<x-app>
    <x-slot:title>Profil</x-slot:title>

    {{-- Custom Styles --}}
    <style>
        #foto {
            display: none;
        }
    </style>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-user-circle me-2"></i>Profil Saya</h1>
        <p class="subtitle mb-0">{{ $setting->app_name }} Unit Layanan Terpadu di {{ $setting->instansi }}</p>
    </div>

    <x-alert />
    
    <div class="modern-card">
        <form action="{{ route('profile.update', auth()->user()->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Avatar Section --}}
            <div class="profile-avatar-section">
                <div class="profile-avatar-wrapper">
                    <img 
                        src="{{ auth()->user()->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('foto_profiles/' . auth()->user()->foto) ? \Illuminate\Support\Facades\Storage::url('foto_profiles/' . auth()->user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=667eea&color=fff&size=150' }}" 
                        alt="Profile Photo" 
                        class="profile-avatar" 
                        id="profilePreview"
                    >
                    <label for="foto" class="profile-avatar-badge" title="Ubah foto profil">
                        <i class="ti ti-camera"></i>
                    </label>
                </div>
                <div class="profile-upload-info">
                    <h4>{{ auth()->user()->name }}</h4>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                    <input type="file" name="foto" id="foto" class="@error('foto') is-invalid @enderror" accept="image/*">
                    @error('foto')
                        <div class="text-danger mt-2 small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Info Notice --}}
            <div class="info-card">
                <p>
                    <i class="ti ti-info-circle"></i>
                    <span>Pastikan data yang Anda masukkan benar dan sesuai. Tanda <span class="text-danger">*</span> menunjukkan field wajib diisi.</span>
                </p>
            </div>

            {{-- Personal Information Section --}}
            <div class="form-section-title">
                <i class="ti ti-id"></i>
                <span>Informasi Personal</span>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', auth()->user()->name) }}"
                        placeholder="Masukkan nama lengkap"
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="username" class="form-label">
                        Username <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        class="form-control @error('username') is-invalid @enderror" 
                        value="{{ old('username', auth()->user()->username) }}"
                        placeholder="Masukkan username"
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Contact Information Section --}}
            <div class="form-section-title mt-4">
                <i class="ti ti-address-book"></i>
                <span>Informasi Kontak</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">
                        Email <span class="text-danger">*</span>
                        @if(auth()->user()->status_account == 'active')
                            <span class="verified-badge">
                                <i class="ti ti-rosette-discount-check"></i>
                                Terverifikasi
                            </span>
                        @endif
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        class="form-control @if(auth()->user()->status_account == 'active') bg-light @endif @error('email') is-invalid @enderror" 
                        value="{{ old('email', auth()->user()->email) }}" 
                        @if(auth()->user()->status_account == 'active') readonly @endif
                        placeholder="contoh@email.com"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if(auth()->user()->status_account == 'active')
                        <small class="text-muted d-block mt-2">
                            <i class="ti ti-lock"></i> Email terverifikasi tidak dapat diubah
                        </small>
                    @endif
                </div>

                <div class="col-12 col-md-6">
                    <label for="phone" class="form-label">
                        Nomor Telepon <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="phone" 
                        id="phone" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        value="{{ old('phone', auth()->user()->phone) }}"
                        placeholder="08xxxxxxxxxx"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="d-flex justify-content-end gap-3 mt-4">
                <x-button
                    type="submit"
                    id="updateProfileButton"
                    class="btn-modern-primary"
                    component_type="loading"
                >
                    <i class="ti ti-check me-2"></i>
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </div>

    {{-- JavaScript untuk Preview Image --}}
    <script>
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app>
