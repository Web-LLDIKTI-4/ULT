<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Jadwal Kegiatan</x-slot:title>
    <x-slot:breadcrumb>Tambah Kegiatan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('jadwal-kegiatan.store') }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control bg-light @error('nama_kegiatan') is-invalid @enderror" value="{{ old('nama_kegiatan') }}" placeholder="Masukkan Nama Kegiatan">
                    @error('nama_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="bersangkutan" class="form-label">Bersangkutan</label>
                    <input type="text" name="bersangkutan" id="bersangkutan" class="form-control bg-light @error('bersangkutan') is-invalid @enderror" value="{{ old('bersangkutan') }}" placeholder="ex: John Doe, All Staff">
                    @error('bersangkutan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control bg-light @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="ex: Ruang Rapat 1">
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="jadwal_mulai" class="form-label">Jadwal Mulai Kegiatan</label>
                    <input type="datetime-local" name="jadwal_mulai" id="jadwal_mulai" class="form-control bg-light @error('jadwal_mulai') is-invalid @enderror" value="{{ old('jadwal_mulai') }}" placeholder="Masukkan Mulai Waktu Kegiatan">
                    @error('jadwal_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="jadwal_selesai" class="form-label">Jadwal Selesai Kegiatan</label>
                    <input type="datetime-local" name="jadwal_selesai" id="jadwal_selesai" class="form-control bg-light @error('jadwal_selesai') is-invalid @enderror" value="{{ old('jadwal_selesai') }}" placeholder="Masukkan Selesai Waktu Kegiatan">
                    @error('jadwal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control bg-light @error('keterangan') is-invalid @enderror" rows="7" placeholder="Masukkan Keterangan Kegiatan">{{ old('keterangan') }}</textarea>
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
                    Simpan
                </x-button>
                <x-button
                    type="button"
                    class="btn-danger"
                    onclick="window.location.href='{{ route('jadwal-kegiatan.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>
</x-app>