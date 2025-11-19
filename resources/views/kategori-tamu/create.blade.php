<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('kategori-tamu.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control @if($errors->has('nama_kategori')) is-invalid @endif" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}">
                @if($errors->has('nama_kategori'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_kategori') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('kategori-tamu.index') }}" />
        </form>
    </div>
</x-app>
