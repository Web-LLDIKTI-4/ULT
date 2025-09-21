<x-app>
    <x-slot:title>Edit Penanggung Jawab Kegiatan</x-slot:title>
    <x-slot:breadcrumb>Edit Penanggung Jawab Kegiatan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('penanggung-jawab-kegiatan.update', $pj_kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_pj" class="form-label">Nama PJ Kegiatan</label>
                <input type="text" class="form-control @if($errors->has('nama_pj')) is-invalid @endif" id="nama_pj" name="nama_pj" value="{{ old('nama_pj', $pj_kegiatan->nama_pj) }}">
                @if($errors->has('nama_pj'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_pj') }}
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button 
                    type="submit" 
                    id="submitPenanggungJawabKegiatanButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('penanggung-jawab-kegiatan.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>