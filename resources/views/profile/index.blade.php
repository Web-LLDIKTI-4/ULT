<x-app>
    <x-slot:title>Profile</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('profile.update', auth()->user()->id) }}" method="POST" enctype="multipart/form-data">
            {{-- CSRF Token and Method --}}
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="foto" class="form-label">Foto Profil</label>
                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="email" class="form-label">
                        Email <span class="text-danger">*</span>
                        @if(auth()->user()->status_account == 'active')
                            <i class="ti ti-rosette-discount-check text-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Email terverifikasi"></i>
                        @endif
                    </label>
                    <input type="email" name="email" id="email" class="form-control @if(auth()->user()->status_account == 'active') bg-light @endif @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" @if(auth()->user()->status_account == 'active') readonly @endif>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', auth()->user()->username) }}">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', auth()->user()->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <x-button
                type="submit"
                id="updateProfileButton"
                class="btn-primary ms-auto d-block"
                component_type="loading"
            >
                <i class="ti ti-check me-1"></i>
                Simpan
            </x-button>
        </form>
    </div>
</x-app>
