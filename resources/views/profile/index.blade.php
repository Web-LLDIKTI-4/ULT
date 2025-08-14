<x-app app_name="{{ $setting->app_name}}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_large }}" logo_icon="{{ $setting->logo_small }}">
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
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', auth()->user()->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <x-button
                type="submit"
                class="btn-custom ms-auto d-block"
                theme_color="{{ $setting->theme_color }}"
                id="updateProfileButton"
                loading_button="true"
            >
                Simpan
            </x-button>
        </form>
    </div>
</x-app>
