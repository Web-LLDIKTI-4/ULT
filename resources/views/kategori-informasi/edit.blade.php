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
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('kategori-informasi.index') }}" />
        </form>
    </div>
</x-app>
