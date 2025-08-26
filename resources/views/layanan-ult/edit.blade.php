<x-app>
    @if (auth()->user()->roles->id === 1)
        <x-slot:title>Layanan</x-slot:title>
    @else
        <x-slot:title>Operator</x-slot:title>
    @endif
    <x-slot:breadcrumb>Edit Layanan ULT</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('ult.update', $layananULT->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="nama" class="form-label">Nama Pelapor</label>
                    <input type="text" class="form-control bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama pelapor" value="{{ old('nama', $layananULT->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tujuan" class="form-label">Tujuan</label>
                    <input type="text" class="form-control bg-light @error('tujuan') is-invalid @enderror" id="tujuan" name="tujuan" placeholder="Masukkan tujuan layanan" value="{{ old('tujuan', $layananULT->tujuan) }}">
                    @error('tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control bg-light @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $layananULT->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="klasifikasilayananid" class="form-label">Jenis Layanan</label>
                    <select class="form-select bg-light @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
                        <option value="">Pilih Jenis Layanan</option>
                        @foreach ($klasifikasi_layanan as $klasifikasi)
                            <option value="{{ $klasifikasi->id }}" {{ old('klasifikasilayananid', $layananULT->klasifikasilayananid) == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                        @endforeach
                    </select>
                    @error('klasifikasilayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="timkerjaid" class="form-label">Tim Kerja</label>
                    <select class="form-select bg-light @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
                        <option value="">Pilih Tim Kerja</option>
                        @foreach ($tim_kerja as $tim)
                            <option value="{{ $tim->id }}" {{ old('timkerjaid', $layananULT->timkerjaid) == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('timkerjaid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col" id="bukti_tindaklanjut">
                    <label for="bukti_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control bg-light @error('bukti_tindaklanjut') is-invalid @enderror" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('bukti_tindaklanjut', $layananULT->bukti_tindaklanjut) }}</textarea>
                    @error('bukti_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control bg-light @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi', $layananULT->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="updateLayananULTButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('ult.index') }}'"
                >
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>