<x-app>
    <x-slot:title>Tambah Jenis Layanan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('jenis-layanan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_layanan" class="form-label">Nama Layanan</label>
                <input type="text" class="form-control @if($errors->has('nama_layanan')) is-invalid @endif" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}">
                @if($errors->has('nama_layanan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_layanan') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button id="saveJenisLayanan" type="submit" class="btn-primary ms-auto d-block" component_type="loading">
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('jenis-layanan.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
