<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <div class="card p-3">
        <form action="{{ route('rekapitulasi-audiensi.update', $rekap->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="nama_tamu" class="form-label">Nama Tamu <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_tamu') is-invalid @enderror" id="nama_tamu" name="nama_tamu" value="{{ old('nama_tamu', $rekap->nama_tamu) }}">
                    @error('nama_tamu')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="asal_tamu" class="form-label">Asal Tamu <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('asal_tamu') is-invalid @enderror" id="asal_tamu" name="asal_tamu" value="{{ old('asal_tamu', $rekap->asal_tamu) }}">
                    @error('asal_tamu')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="kontak" class="form-label">Kontak Tamu <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kontak') is-invalid @enderror" id="kontak" name="kontak" value="{{ old('kontak', $rekap->kontak) }}">
                    @error('kontak')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tanggal_audiensi" class="form-label">Tanggal Audiensi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_audiensi') is-invalid @enderror" id="tanggal_audiensi" name="tanggal_audiensi" value="{{ old('tanggal_audiensi', $rekap->tanggal_audiensi) }}">
                    @error('tanggal_audiensi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div>
                <label for="hasil" class="form-label">Hasil Audiensi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('hasil') is-invalid @enderror" id="hasil" name="hasil" rows="3">{{ old('hasil', $rekap->hasil) }}</textarea>
                @error('hasil')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="catatan" class="form-label">Catatan / Tindak Lanjut</label>
                <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $rekap->catatan) }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-3">
                <x-button id="saveRekapAudiensi" type="submit" class="btn-primary" component_type="loading">
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location='{{ route('rekapitulasi-audiensi.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>