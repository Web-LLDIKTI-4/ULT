<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Pengaduan</x-slot:title>
    <x-slot:breadcrumb>Edit Panduan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('panduan.update', $panduan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Panduan</label>
                <input type="text" class="form-control bg-light @error('judul') is-invalid @enderror" id="judul" name="judul" placeholder="Masukkan Judul Panduan" value="{{ old('judul', $panduan->judul) }}">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="deskripsi" class="form-label">Deskripsi Pengaduan</label>
                <textarea class="form-control bg-light @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="7" placeholder="Deskripsi Panduan">{{ old('deskripsi', $panduan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="submitPengaduanButton"
                    class="ms-auto d-block" 
                    theme_color="{{ $setting->theme_color }}"
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('panduan.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>
</x-app>