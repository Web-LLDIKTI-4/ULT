<x-app>
    <x-slot:title>Edit Data</x-slot:title>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('kategori-informasi.update', $kategori_informasi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kategori_informasi" class="form-label">Nama Kategori Informasi <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_kategori_informasi') is-invalid @enderror" id="nama_kategori_informasi" name="nama_kategori_informasi" value="{{ old('nama_kategori_informasi', $kategori_informasi->nama_kategori_informasi) }}">
                @error('nama_kategori_informasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="saveKategoriInformasi"
                    class="btn-primary" 
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class=" btn-danger" 
                    onclick="window.location.href='{{ route('kategori-informasi.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
