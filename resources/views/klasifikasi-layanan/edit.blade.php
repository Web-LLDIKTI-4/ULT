<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Klasifikasi Layanan</x-slot:title>
    <x-slot:breadcrumb>Edit Klasifikasi Layanan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('klasifikasi-layanan.update', $klasifikasi_layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_klasifikasi" class="form-label">Nama Klasifikasi</label>
                <input type="text" class="form-control bg-light @if($errors->has('nama_klasifikasi')) is-invalid @endif" id="nama_klasifikasi" name="nama_klasifikasi" value="{{ old('nama_klasifikasi', $klasifikasi_layanan->nama_klasifikasi) }}">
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
                    theme_color="{{ $setting->theme_color }}"
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('klasifikasi-layanan.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>
</x-app>