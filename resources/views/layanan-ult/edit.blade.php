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
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama pelapor" value="{{ old('nama', $layananULT->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="perihal" class="form-label">Perihal</label>
                    <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" placeholder="Masukkan perihal" value="{{ old('perihal', $layananULT->perihal) }}">
                    @error('perihal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $layananULT->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="klasifikasilayananid" class="form-label">Jenis Layanan</label>
                    <select class="form-select @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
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
                    <label for="timkerjaid" class="form-label">PIC Tim Kerja</label>
                    <select class="form-select @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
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
            <div class="form-check">
                <input class="form-check-input" name="dokumen" type="checkbox" value="YA" id="berkas" {{ old('dokumen', $layananULT->dokumen) == 'YA' ? 'checked' : '' }}>
                <label class="form-check-label" for="berkas">
                    Mengajukan Berkas
                </label>
            </div>
            <div class="d-none" id="berkasFields">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', $layananULT->tanda_terima->nama_berkas) }}">
                        @error('nama_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas', $layananULT->tanda_terima->jumlah_berkas) }}">
                        @error('jumlah_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex flex-column mt-3">
                    <label class="form-label">Kelengkapan <span class="text-danger">*</span></label>
                    <div class="d-flex">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="kelengkapan" value="{{ old('kelengkapan', 'Lengkap') }}" {{ old('kelengkapan', $layananULT->tanda_terima->kelengkapan) == 'Lengkap' ? 'checked' : '' }}>
                            <label class="form-check-label" for="kelengkapan">
                                Lengkap
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan', $layananULT->tanda_terima->kelengkapan) == 'Tidak Lengkap' ? 'checked' : '' }}>
                            <label class="form-check-label" for="tidak_lengkap">
                                Tidak Lengkap
                            </label>
                        </div>
                        @error('kelengkapan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col" id="kekurangan_berkas">
                    <label for="kekurangan" class="form-label">Kekurangan</label>
                    <textarea class="form-control" id="kekurangan" name="kekurangan" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('kekurangan', $layananULT->tanda_terima->kekurangan) }}</textarea>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col" id="bukti_tindaklanjut">
                    <label for="bukti_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control @error('bukti_tindaklanjut') is-invalid @enderror" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('bukti_tindaklanjut', $layananULT->bukti_tindaklanjut) }}</textarea>
                    @error('bukti_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi', $layananULT->deskripsi) }}</textarea>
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
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('ult.index') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const berkasCheckbox = document.getElementById('berkas');
            const berkasFields = document.getElementById('berkasFields');
            const kelengkapanRadios = document.getElementsByName('kelengkapan');
            const kekuranganBerkas = document.getElementById('kekurangan_berkas');
    
            // Fungsi untuk menampilkan atau menyembunyikan bidang berkas
            function toggleBerkasFields() {
                if (berkasCheckbox.checked) {
                    berkasFields.classList.remove('d-none');
                    document.getElementById('nama_berkas').value = "{{ old('nama_berkas', optional($layananULT->tanda_terima)->nama_berkas) }}";
                    document.getElementById('jumlah_berkas').value = "{{ old('jumlah_berkas', optional($layananULT->tanda_terima)->jumlah_berkas) }}";
                    // Set radio kelengkapan sesuai database
                    let kelengkapanValue = "{{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) }}";
                    kelengkapanRadios.forEach(radio => {
                        radio.checked = (radio.value === kelengkapanValue);
                    });
                    // Tampilkan kekurangan jika kelengkapan 'Tidak Lengkap'
                    if (kelengkapanValue === 'Tidak Lengkap') {
                        kekuranganBerkas.classList.remove('d-none');
                        document.getElementById('kekurangan').value = `{{ old('kekurangan', optional($layananULT->tanda_terima)->kekurangan) }}`;
                    } else {
                        kekuranganBerkas.classList.add('d-none');
                        document.getElementById('kekurangan').value = '';
                    }
                } else {
                    berkasFields.classList.add('d-none');
                    document.getElementById('nama_berkas').value = '';
                    document.getElementById('jumlah_berkas').value = '';
                    kelengkapanRadios.forEach(radio => radio.checked = false);
                    kekuranganBerkas.classList.add('d-none');
                    document.getElementById('kekurangan').value = '';
                }
            }
    
            // Fungsi untuk menampilkan atau menyembunyikan bidang kekurangan berkas
            function toggleKekuranganBerkas() {
                const selectedValue = Array.from(kelengkapanRadios).find(radio => radio.checked)?.value;
                if (selectedValue === 'Tidak Lengkap') {
                    kekuranganBerkas.classList.remove('d-none');
                    document.getElementById('kekurangan').value = `{{ old('kekurangan', optional($layananULT->tanda_terima)->kekurangan) }}`;
                } else {
                    kekuranganBerkas.classList.add('d-none');
                    document.getElementById('kekurangan').value = '';
                }
            }
    
            // Event listener untuk checkbox berkas
            berkasCheckbox.addEventListener('change', toggleBerkasFields);
            kelengkapanRadios.forEach(radio => radio.addEventListener('change', toggleKekuranganBerkas));
    
            // Tampilkan langsung jika dokumen di database YA atau old input
            let dokumenOld = "{{ old('dokumen', $layananULT->dokumen) }}";
            let kelengkapanOld = "{{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) }}";
    
            if (dokumenOld === 'YA') {
                berkasCheckbox.checked = true;
                berkasFields.classList.remove('d-none');
            } else {
                berkasCheckbox.checked = false;
                berkasFields.classList.add('d-none');
            }
    
            if (kelengkapanOld === 'Tidak Lengkap') {
                kelengkapanRadios.forEach(radio => {
                    if (radio.value === 'Tidak Lengkap') radio.checked = true;
                });
                kekuranganBerkas.classList.remove('d-none');
            } else {
                kekuranganBerkas.classList.add('d-none');
            }
        });
    </script>
</x-app>