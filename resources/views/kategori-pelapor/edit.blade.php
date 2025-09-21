<x-app>
    <x-slot:title>Kategori Pelapor</x-slot:title>
    <x-slot:breadcrumb>Edit Kategori Pelapor</x-slot:breadcrumb>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('kategori-pelapor.update', $kategori_pelapor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control @if($errors->has('nama_kategori')) is-invalid @endif" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori_pelapor->nama_kategori) }}">
                @if($errors->has('nama_kategori'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_kategori') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitKategoriPelaporButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class=" btn-danger" 
                    onclick="window.location.href='{{ route('kategori-pelapor.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>