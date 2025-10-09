<x-app>
    <x-slot:title>Tambah Tim Kerja</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('tim-kerja.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_tim" class="form-label">Nama PIC Tim Kerja</label>
                <input type="text" class="form-control @if($errors->has('nama_tim')) is-invalid @endif" id="nama_tim" name="nama_tim" value="{{ old('nama_tim') }}">
                @if($errors->has('nama_tim'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_tim') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="saveTimKerja"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('tim-kerja.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
