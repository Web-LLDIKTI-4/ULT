<x-app>
    <x-slot:title>Edit Platform Pengaduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('platform-pengaduan.update', $platform_pengaduan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_platform" class="form-label">Nama Platform</label>
                <input type="text" class="form-control @error('nama_platform') is-invalid @enderror" id="nama_platform" name="nama_platform" value="{{ old('nama_platform', $platform_pengaduan->nama_platform) }}">
                @error('nama_platform')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="savePlatformPengaduanButton"
                    class="btn-primary ms-auto d-block"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('platform-pengaduan.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
