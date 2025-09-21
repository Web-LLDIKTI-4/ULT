<x-app>
    <x-slot:title>Status Layanan</x-slot:title>
    <x-slot:breadcrumb>Tambah Data</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('status-tindaklanjut.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_status_tindaklanjut" class="form-label">Nama Status Tindaklanjut</label>
                <input type="text" class="form-control @if($errors->has('nama_status_tindaklanjut')) is-invalid @endif" id="nama_status_tindaklanjut" name="nama_status_tindaklanjut" value="{{ old('nama_status_tindaklanjut') }}">
                @if($errors->has('nama_status_tindaklanjut'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_status_tindaklanjut') }}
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
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('status-tindaklanjut.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>