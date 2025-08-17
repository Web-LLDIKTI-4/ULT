<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Tim Kerja</x-slot:title>
    <x-slot:breadcrumb>Edit Tim Kerja</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('tim-kerja.update', $tim_kerja->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_tim" class="form-label">Nama Tim</label>
                <input type="text" class="form-control bg-light @if($errors->has('nama_tim')) is-invalid @endif" id="nama_tim" name="nama_tim" value="{{ old('nama_tim', $tim_kerja->nama_tim) }}">
                @if($errors->has('nama_tim'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_tim') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitTimKerjaButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('tim-kerja.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>
</x-app>