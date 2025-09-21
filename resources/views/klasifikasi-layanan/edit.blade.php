<x-app>
    <x-slot:title>Klasifikasi Layanan</x-slot:title>
    <x-slot:breadcrumb>Edit Klasifikasi Layanan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('klasifikasi-layanan.update', $klasifikasi_layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_klasifikasi" class="form-label">Nama Klasifikasi</label>
                <input type="text" class="form-control @if($errors->has('nama_klasifikasi')) is-invalid @endif" id="nama_klasifikasi" name="nama_klasifikasi" value="{{ old('nama_klasifikasi', $klasifikasi_layanan->nama_klasifikasi) }}">
                @if($errors->has('nama_klasifikasi'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_klasifikasi') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitKlasifikasiLayananButton"
                    class="btn-primary ms-auto d-block"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('klasifikasi-layanan.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>