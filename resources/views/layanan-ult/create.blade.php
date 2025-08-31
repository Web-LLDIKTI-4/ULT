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
        <form action="{{ route('ult.store') }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama" value="{{ old('nama') }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="asal" class="form-label">Asal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('asal') is-invalid @enderror" id="asal" name="asal" placeholder="Masukkan asal" value="{{ old('asal') }}">
                    @error('asal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div>
                <label for="perihal" class="form-label">Perihal <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light @error('perihal') is-invalid @enderror" id="perihal" name="perihal" placeholder="Masukkan perihal" value="{{ old('perihal') }}">
                @error('perihal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control bg-light @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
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
                <div class="col">
                    <label for="timkerjaid" class="form-label">PIC Tim Kerja <span class="text-danger">*</span></label>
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
            <div class="form-check">
                <input class="form-check-input" name="dokumen" type="checkbox" value="YA" id="berkas" {{ old('dokumen') == 'YA' ? 'checked' : '' }}>
                <label class="form-check-label" for="berkas">
                    Mengajukan Berkas
                </label>
            </div>
            <div class="d-none" id="berkasFields">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-light @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas') }}">
                        @error('nama_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bg-light @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas') }}">
                        @error('jumlah_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex flex-column mt-3">
                    <label class="form-label">Kelengkapan <span class="text-danger">*</span></label>
                    <div class="d-flex">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="kelengkapan" value="Lengkap" {{ old('kelengkapan') == 'Lengkap' ? 'checked' : '' }}>
                            <label class="form-check-label" for="kelengkapan">
                                Lengkap
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan') == 'Tidak Lengkap' ? 'checked' : '' }}>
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
                    <textarea class="form-control bg-light" id="kekurangan" name="kekurangan" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('kekurangan') }}</textarea>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col" id="deskripsi_tindaklanjut">
                    <label for="bukti_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control bg-light" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('bukti_tindaklanjut') }}</textarea>
                </div>
                <div class="col">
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
                    class="btn-primary ms-md-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ url()->previous() }}'"
                >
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
                } else {
                    berkasFields.classList.add('d-none');
                    // Reset nilai bidang berkas saat disembunyikan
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
                } else {
                    kekuranganBerkas.classList.add('d-none');
                    document.getElementById('kekurangan').value = '';
                }
            }

            // Event listener untuk checkbox berkas
            berkasCheckbox.addEventListener('change', toggleBerkasFields);
            kelengkapanRadios.forEach(radio => radio.addEventListener('change', toggleKekuranganBerkas));

            toggleBerkasFields(); // Inisialisasi tampilan berdasarkan status checkbox
            toggleKekuranganBerkas(); // Inisialisasi tampilan berdasarkan pilihan kel
        });
    </script>
</x-app>