<x-app>
    <x-slot:title>Status Pengaduan</x-slot:title>
    <x-slot:breadcrumb>Edit Status Pengaduan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('status-pengaduan.update', $status_pengaduan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_status_pengaduan" class="form-label">Nama Status Pengaduan</label>
                <input type="text" class="form-control @if($errors->has('nama_status_pengaduan')) is-invalid @endif" id="nama_status_pengaduan" name="nama_status_pengaduan" value="{{ old('nama_status_pengaduan', $status_pengaduan->nama_status_pengaduan) }}">
                @if($errors->has('nama_status_pengaduan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_status_pengaduan') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitStatusPengaduanButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('status-pengaduan.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>