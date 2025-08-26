<x-app>
    <x-slot:title>Data Layanan</x-slot:title>
    <x-slot:breadcrumb>Edit Layanan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3 col">
                <label for="jenispelayananid" class="form-label">Jenis Pelayanan</label>
                <select class="form-select bg-light @error('jenispelayananid') is-invalid @enderror" id="jenispelayananid" name="jenispelayananid">
                    <option value="">- Pilih Jenis Pelayanan -</option>
                    @foreach ($jenis_pelayanan as $pelayanan)
                        <option value="{{ $pelayanan->id }}" {{ old('jenispelayananid', $layanan->jenispelayananid) == $pelayanan->id ? 'selected' : '' }}>{{ $pelayanan->nama_jenis_pelayanan }}</option>
                    @endforeach
                </select>
                @error('jenispelayananid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Instagram --}}
            <div class="d-none mb-3" id="form_wrapper_instagram">
                <label for="identitas_pelapor_instagram" class="form-label">Username Pelapor</label>
                <input type="text" class="form-control bg-light @error('identitas_pelapor_instagram') is-invalid @enderror" id="identitas_pelapor_instagram" name="identitas_pelapor_instagram" placeholder="Masukkan username pelapor" value="{{ old('identitas_pelapor_instagram', $layanan->nama) }}">
                @error('identitas_pelapor_instagram')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Whatsapp --}}
            <div class="d-none mb-3" id="form_wrapper_whatsapp">
                <label for="identitas_pelapor_whatsapp" class="form-label">Nomor Whatsapp Pelapor</label>
                <input type="number" class="form-control bg-light @error('identitas_pelapor_whatsapp') is-invalid @enderror" id="identitas_pelapor_whatsapp" name="identitas_pelapor_whatsapp" placeholder="Masukkan nomor Whatsapp pelapor" value="{{ old('identitas_pelapor_whatsapp', $layanan->nama) }}">
                @error('identitas_pelapor_whatsapp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Email --}}
            <div class="d-none mb-3" id="form_wrapper_email">
                <label for="identitas_pelapor_email" class="form-label">Email Pelapor</label>
                <input type="email" class="form-control bg-light @error('identitas_pelapor_email') is-invalid @enderror" id="identitas_pelapor_email" name="identitas_pelapor_email" placeholder="Masukkan email pelapor" value="{{ old('identitas_pelapor_email', $layanan->nama) }}">
                @error('identitas_pelapor_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Lapor --}}
            <div class="d-none mb-3" id="form_wrapper_lapor">
                <label for="identitas_pelapor_lapor" class="form-label">Nama Pelapor</label>
                <input type="text" class="form-control bg-light @error('identitas_pelapor_lapor') is-invalid @enderror" id="identitas_pelapor_lapor" name="identitas_pelapor_lapor" placeholder="Masukkan nama pelapor" value="{{ old('identitas_pelapor_lapor', $layanan->nama) }}">
                @error('identitas_pelapor_lapor')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Lainnya --}}
            <div class="d-none mb-3" id="form_wrapper_lainnya">
                <label for="nama" class="form-label">Identitas Pelapor</label>
                <input type="text" class="form-control bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama pelapor" value="{{ old('nama', $layanan->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="kategoripelaporid" class="form-label">Kategori Pelapor</label>
                    <select class="form-select bg-light @error('kategoripelaporid') is-invalid @enderror" id="kategoripelaporid" name="kategoripelaporid">
                        <option value="">Pilih Kategori Pelapor</option>
                        @foreach ($kategori_pelapor as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategoripelaporid', $layanan->kategoripelaporid) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategoripelaporid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control bg-light @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $layanan->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="klasifikasilayananid" class="form-label">Klasifikasi Layanan</label>
                    <select class="form-select bg-light @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
                        <option value="">Pilih Klasifikasi Layanan</option>
                        @foreach ($klasifikasi_layanan as $klasifikasi)
                            <option value="{{ $klasifikasi->id }}" {{ old('klasifikasilayananid', $layanan->klasifikasilayananid) == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                        @endforeach
                    </select>
                    @error('klasifikasilayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="statuslayananid" class="form-label">Status</label>
                    <select class="form-select bg-light @error('statuslayananid') is-invalid @enderror" id="statuslayananid" name="statuslayananid">
                        <option value="">Pilih Status</option>
                        @foreach ($status_layanan as $status)
                            <option value="{{ $status->id }}" {{ old('statuslayananid', $layanan->statuslayananid) == $status->id ? 'selected' : '' }}>{{ $status->nama_status }}</option>
                        @endforeach
                    </select>
                    @error('statuslayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col d-none" id="tanggal_tindaklanjut_div">
                    <label for="tanggal_tindaklanjut" class="form-label">Tanggal Tindak Lanjut</label>
                    <input type="date" class="form-control bg-light @error('tanggal_tindaklanjut') is-invalid @enderror" id="tanggal_tindaklanjut_form" name="tanggal_tindaklanjut" value="{{ old('tanggal_tindaklanjut', $layanan->tanggal_tindaklanjut) }}">
                    @error('tanggal_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="timkerjaid" class="form-label">Tim Kerja</label>
                    <select class="form-select bg-light @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
                        <option value="">Pilih Tim Kerja</option>
                        @foreach ($tim_kerja as $tim)
                            <option value="{{ $tim->id }}" {{ old('timkerjaid', $layanan->timkerjaid) == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('timkerjaid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col d-none" id="bukti_tindaklanjut_div">
                    <label for="bukti_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control bg-light @error('bukti_tindaklanjut') is-invalid @enderror" id="bukti_tindaklanjut_form" name="bukti_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('bukti_tindaklanjut', $layanan->bukti_tindaklanjut) }}</textarea>
                    @error('bukti_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="deskripsi" class="form-label">Deskripsi Pengaduan</label>
                    <textarea class="form-control bg-light @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="updateLayananButton"
                    class="btn-primary ms-auto d-block"
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('layanan.index') }}'"
                >
                    Kembali
                </x-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const jenisPelayananSelect = document.getElementById('jenispelayananid');
            const formWrapperInstagram = document.getElementById('form_wrapper_instagram');
            const formWrapperWhatsapp = document.getElementById('form_wrapper_whatsapp');
            const formWrapperEmail = document.getElementById('form_wrapper_email');
            const formWrapperLapor = document.getElementById('form_wrapper_lapor');
            const formWrapperLainnya = document.getElementById('form_wrapper_lainnya');

            function setDisabledState(wrapper, state) {
                const input = wrapper.querySelector('input, textarea');
                if (input) input.disabled = state;
            }

            function toggleFormWrapper() {
                const selectedValue = jenisPelayananSelect.value;
                // Hide all and disable their inputs
                [formWrapperInstagram, formWrapperWhatsapp, formWrapperEmail, formWrapperLapor, formWrapperLainnya].forEach(wrapper => {
                    wrapper.classList.add('d-none');
                    setDisabledState(wrapper, true);
                });
                // Show and enable the relevant input
                if (selectedValue === '1') {
                    formWrapperInstagram.classList.remove('d-none');
                    setDisabledState(formWrapperInstagram, false);
                } else if (selectedValue === '2') {
                    formWrapperWhatsapp.classList.remove('d-none');
                    setDisabledState(formWrapperWhatsapp, false);
                } else if (selectedValue === '3') {
                    formWrapperEmail.classList.remove('d-none');
                    setDisabledState(formWrapperEmail, false);
                } else if (selectedValue === '4') {
                    formWrapperLapor.classList.remove('d-none');
                    setDisabledState(formWrapperLapor, false);
                } else if (selectedValue !== '') {
                    formWrapperLainnya.classList.remove('d-none');
                    setDisabledState(formWrapperLainnya, false);
                }
            }
            jenisPelayananSelect.addEventListener('change', toggleFormWrapper);
            toggleFormWrapper();

            const statusLayananSelect = document.getElementById('statuslayananid');
            const tanggalTindaklanjutDiv = document.getElementById('tanggal_tindaklanjut_div');
            const tanggalTindaklanjutForm = document.getElementById('tanggal_tindaklanjut_form');
            const buktiTindaklanjutDiv = document.getElementById('bukti_tindaklanjut_div');
            const buktiTindaklanjutForm = document.getElementById('bukti_tindaklanjut_form');
            function toggleTindakLanjutFields() {
                const selectedValue = statusLayananSelect.value;
                if (selectedValue === '1') { // Assuming '2' is the value for "Sudah Ditindaklanjuti"
                    tanggalTindaklanjutDiv.classList.remove('d-none');
                    buktiTindaklanjutDiv.classList.remove('d-none');
                } else {
                    tanggalTindaklanjutDiv.classList.add('d-none');
                    buktiTindaklanjutDiv.classList.add('d-none');
                    tanggalTindaklanjutForm.value = '';
                    buktiTindaklanjutForm.value = '';
                }
            }
            statusLayananSelect.addEventListener('change', toggleTindakLanjutFields);
            toggleTindakLanjutFields();
        });
    </script>
</x-app>