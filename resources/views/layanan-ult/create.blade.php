<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>
    <x-slot:breadcrumb>Tambah Layanan ULT</x-slot:breadcrumb>

    <x-alert />
    {{-- @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif --}}
    <div class="card p-3">
        <form action="{{ route('ult.store') }}" method="POST">
            @csrf
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="nama" class="form-label">Nama Pelapor <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama pelapor" value="{{ old('nama') }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tujuan" class="form-label">Tujuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('tujuan') is-invalid @enderror" id="tujuan" name="tujuan" placeholder="Masukkan tujuan" value="{{ old('tujuan') }}">
                    @error('tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control bg-light @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="klasifikasilayananid" class="form-label">Klasifikasi Layanan <span class="text-danger">*</span></label>
                    <select class="form-select bg-light @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
                        <option value="">Pilih Klasifikasi Layanan</option>
                        @foreach ($klasifikasi_layanan as $klasifikasi)
                            <option value="{{ $klasifikasi->id }}" {{ old('klasifikasilayananid') == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                        @endforeach
                    </select>
                    @error('klasifikasilayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="timkerjaid" class="form-label">Tim Kerja <span class="text-danger">*</span></label>
                    <select class="form-select bg-light @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
                        <option value="">Pilih Tim Kerja</option>
                        @foreach ($tim_kerja as $tim)
                            <option value="{{ $tim->id }}" {{ old('timkerjaid') == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('timkerjaid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col" id="deskripsi_tindaklanjut">
                    <label for="bukti_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control bg-light" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('bukti_tindaklanjut') }}</textarea>
                </div>
                <div class="mb-3 col">
                    <label for="deskripsi" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                    <textarea class="form-control bg-light @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="submitLayananULTButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-primary" 
                    onclick="window.location.href='{{ url()->previous() }}'"
                >
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>