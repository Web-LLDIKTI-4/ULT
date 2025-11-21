<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('jadwal-kegiatan-pimpinan.update', $jadwal_kegiatan_pimpinan->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_kegiatan" class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old('nama_kegiatan', $jadwal_kegiatan_pimpinan->nama_kegiatan) }}" placeholder="Masukkan Nama Kegiatan">
                @error('nama_kegiatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="tanggal_mulai_acara" class="form-label">Tanggal Mulai Acara <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="tanggal_mulai_acara" id="tanggal_mulai_acara" class="form-control @error('tanggal_mulai_acara') is-invalid @enderror" value="{{ old('tanggal_mulai_acara', $jadwal_kegiatan_pimpinan->tanggal_mulai_acara ? \Carbon\Carbon::parse($jadwal_kegiatan_pimpinan->tanggal_mulai_acara)->format('Y-m-d\TH:i') : '') }}" placeholder="Masukkan Waktu Kegiatan">
                    @error('tanggal_mulai_acara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tanggal_selesai_acara" class="form-label">Tanggal Selesai Acara</label>
                    <input type="datetime-local" name="tanggal_selesai_acara" id="tanggal_selesai_acara" class="form-control @error('tanggal_selesai_acara') is-invalid @enderror" value="{{ old('tanggal_selesai_acara', $jadwal_kegiatan_pimpinan->tanggal_selesai_acara ? \Carbon\Carbon::parse($jadwal_kegiatan_pimpinan->tanggal_selesai_acara)->format('Y-m-d\TH:i') : '') }}" placeholder="Masukkan Waktu Kegiatan">
                    @error('tanggal_selesai_acara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col">
                <label for="tempat_kegiatan" class="form-label">Tempat Kegiatan <span class="text-danger">*</span></label>
                <textarea name="tempat_kegiatan" id="tempat_kegiatan" class="form-control @error('tempat_kegiatan') is-invalid @enderror" rows="7" placeholder="ex: Hotel, Aula, Lapangan, dll.">{{ old('tempat_kegiatan', $jadwal_kegiatan_pimpinan->tempat_kegiatan) }}</textarea>
                @error('tempat_kegiatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="7" placeholder="Masukkan Keterangan Kegiatan">{{ old('keterangan', $jadwal_kegiatan_pimpinan->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('jadwal-kegiatan-pimpinan.index') }}" />
        </form>
    </div>
</x-app>
