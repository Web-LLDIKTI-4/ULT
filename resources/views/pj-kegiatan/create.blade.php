<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('penanggung-jawab-kegiatan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_pj" class="form-label">Nama PJ Kegiatan</label>
                <input type="text" class="form-control @if($errors->has('nama_pj')) is-invalid @endif" id="nama_pj" name="nama_pj" value="{{ old('nama_pj') }}">
                @if($errors->has('nama_pj'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_pj') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('penanggung-jawab-kegiatan.index') }}" />
        </form>
    </div>
</x-app>
