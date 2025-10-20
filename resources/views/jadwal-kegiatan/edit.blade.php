<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('jadwal-kegiatan.update', $jadwal_kegiatan->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="nama_kegiatan" class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old('nama_kegiatan', $jadwal_kegiatan->nama_kegiatan) }}" placeholder="Masukkan Nama Kegiatan">
                    @error('nama_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="pj_kegiatan" class="form-label">PJ Kegiatan <span class="text-danger">*</span></label>
                    <select name="pj_kegiatan" id="pj_kegiatan" class="form-select @error('pj_kegiatan') is-invalid @enderror">
                        <option value="">-- Pilih PJ Kegiatan --</option>
                        @foreach ($pj_kegiatan as $pj)
                            <option value="{{ $pj->id }}" {{ old('pj_kegiatan', $jadwal_kegiatan->pj_kegiatan->id) == $pj->id ? 'selected' : '' }}>{{ $pj->nama_pj }}</option>
                        @endforeach
                    </select>
                    @error('pj_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="tanggal" class="form-label">Jadwal Kegiatan <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $jadwal_kegiatan->tanggal) }}" placeholder="Masukkan Tanggal Kegiatan">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $jadwal_kegiatan->lokasi) }}" placeholder="Masukkan Lokasi Kegiatan">
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="7" placeholder="Masukkan Keterangan Kegiatan">{{ old('keterangan', $jadwal_kegiatan->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-end gap-3">
                <x-button
                    type="submit"
                    id="addEventSubmit"
                    class="btn-primary"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button
                    type="button"
                    class="btn-danger"
                    onclick="window.location.href='{{ route('jadwal-kegiatan.data') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
