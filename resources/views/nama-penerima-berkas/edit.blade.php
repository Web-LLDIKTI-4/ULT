<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('nama-penerima-berkas.update', $namaPenerimaBerkas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_penerima" class="form-label">Nama Penerima</label>
                <input type="text" class="form-control @error('nama_penerima') is-invalid @enderror" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', $namaPenerimaBerkas->nama_penerima) }}">
                @error('nama_penerima')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('nama-penerima-berkas.index') }}" />
        </form>
    </div>
</x-app>
