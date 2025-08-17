<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Status Layanan</x-slot:title>
    <x-slot:breadcrumb>Edit Status Layanan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('status-layanan.update', $status_layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_status" class="form-label">Nama Status</label>
                <input type="text" class="form-control bg-light @if($errors->has('nama_status')) is-invalid @endif" id="nama_status" name="nama_status" value="{{ old('nama_status', $status_layanan->nama_status) }}">
                @if($errors->has('nama_status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_status') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitStatusLayananButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('status-layanan.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>
</x-app>