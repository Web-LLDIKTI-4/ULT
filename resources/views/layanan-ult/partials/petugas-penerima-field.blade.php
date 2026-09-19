<div class="mb-5" id="petugas-penerima-field">
    <label for="petugas_penerima" class="form-label">Petugas Penerima <i class="text-sm">(Petugas Yang Menerima) (Opsional)</i></label>
    <select class="form-select select2-single @error('petugas_penerima') is-invalid @enderror" id="petugas_penerima" name="petugas_penerima">
        <option value="">- Pilih Petugas Penerima -</option>
        @foreach ($petugas_penerima as $item)
            <option value="{{ $item->id }}" {{ $selected == $item->id ? 'selected' : '' }}>{{ $item->tujuan_penerima }}</option>
        @endforeach
    </select>
    @error('petugas_penerima')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
