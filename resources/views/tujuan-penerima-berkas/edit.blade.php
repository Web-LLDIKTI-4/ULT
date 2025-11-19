<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('tujuan-penerima-berkas.update', $tujuanPenerimaBerkas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="tujuan_penerima" class="form-label">Tujuan Penerima</label>
                <input type="text" class="form-control select2 @error('tujuan_penerima') is-invalid @enderror" id="tujuan_penerima" name="tujuan_penerima" value="{{ old('tujuan_penerima', $tujuanPenerimaBerkas->tujuan_penerima) }}">
                @error('tujuan_penerima')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('tujuan-penerima-berkas.index') }}" />
        </form>
    </div>
</x-app>
