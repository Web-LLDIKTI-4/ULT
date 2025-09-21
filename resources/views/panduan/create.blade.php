<x-app>
    <x-slot:title>Pengaduan</x-slot:title>
    <x-slot:breadcrumb>Tambah Data</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('panduan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Panduan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" placeholder="Masukkan Judul Panduan" value="{{ old('judul') }}">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="deskripsi" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="7" placeholder="Deskripsi Panduan">{{ old('deskripsi') }}</textarea>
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
</x-app>