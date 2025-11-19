<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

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
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('jenis-layanan.index') }}" />
        </form>
    </div>
</x-app>
