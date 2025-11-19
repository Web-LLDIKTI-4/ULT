<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('jenis-layanan.update', $jenis_layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_layanan" class="form-label">Nama Layanan</label>
                <input type="text" class="form-control @if($errors->has('nama_layanan')) is-invalid @endif" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $jenis_layanan->nama_layanan) }}">
                @if($errors->has('nama_layanan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_klasifikasi') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('jenis-layanan.index') }}" />
        </form>
    </div>
</x-app>
