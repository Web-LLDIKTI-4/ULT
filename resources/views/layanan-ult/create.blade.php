<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>
    <x-slot:breadcrumb>Tambah Data</x-slot:breadcrumb>

    <x-alert />
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif
    <div class="card p-3">
        <form action="{{ route('ult.store') }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div>
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="nama_instansi" class="form-label">Asal / Nama PT / Instansi <span class="text-danger">*</span></label>
                <br />
                <small>
                    <i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!</i>
                </small>
                <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror" id="nama_instansi" name="nama_instansi" placeholder="Masukkan asal" value="{{ old('nama_instansi') }}">
                @error('nama_instansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="perihal" class="form-label">Perihal <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" placeholder="Masukkan perihal" value="{{ old('perihal') }}">
                @error('perihal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="tanggal" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="klasifikasilayananid" class="form-label">Klasifikasi Layanan <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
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
                    <select class="form-select select2-single @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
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
                <div class="col" id="bukti_tindaklanjut">
                    <label for="bukti_tindaklanjut" class="form-label">Bukti Tindak Lanjut</label>
                    <textarea class="form-control" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Bukti Tindak Lanjut">{{ old('bukti_tindaklanjut') }}</textarea>
                </div>
                <div class="col d-none" id="deskripsi_layanan">
                    <label for="deskripsi_layanan" class="form-label">Deskripsi Layanan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_layanan') is-invalid @enderror" id="deskripsi_layanan" name="deskripsi_layanan" rows="4" placeholder="Deskripsi Layanan">{{ old('deskripsi_layanan') }}</textarea>
                    @error('deskripsi_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col d-none" id="deskripsi_pengaduan">
                    <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan') }}</textarea>
                    @error('deskripsi_pengaduan')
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
            <div class="d-none d-flex flex-column gap-3" id="berkasFields">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas') }}">
                        @error('nama_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas') }}">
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
                    <textarea class="form-control" id="kekurangan" name="kekurangan" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('kekurangan') }}</textarea>
                </div> 
                <div class="mt-3">
                    <label for="kekurangan" class="form-label">Tanda Tangan <span class="text-danger">*</span></label>
                    <div style="border:1px solid #ccc; width:300px; height:200px;">
                        <canvas id="signature-pad" width="300" height="200"></canvas>
                        <input type="hidden" name="signature" id="signature">
                    </div>
                    @error('signature')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <x-button type="button" class="btn btn-secondary btn-sm mt-2" id="clear-btn">Tanda Tangan Ulang</x-button>
                </div>
            </div>

            <div class="d-flex gap-3">
                <x-button id="save-btn" type="submit" class="btn-primary ms-auto d-block" component_type="loading">
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('ult.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        const canvas = document.getElementById("signature-pad");
        const signaturePad = new SignaturePad(canvas);

        document.getElementById("clear-btn").addEventListener("click", function () {
            signaturePad.clear();
            document.getElementById("signature").value = '';
        });

        document.getElementById("save-btn").addEventListener("click", function () {
            // tetap biarkan default submit, logika utama di event submit form
        });

        // Event submit form: isi hidden input dengan data signature (base64)
        const formUlt = document.querySelector('form[action="{{ route('ult.store') }}"]');
        if (formUlt) {
            formUlt.addEventListener('submit', function(e){
                if (signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Silakan isi tanda tangan terlebih dahulu.');
                    return false;
                }
                document.getElementById("signature").value = signaturePad.toDataURL("image/png");
            });
        }
    </script>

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

            const klasifikasiSelect = document.getElementById('klasifikasilayananid');
            const deskripsiLayanan = document.getElementById('deskripsi_layanan');
            const deskripsiPengaduan = document.getElementById('deskripsi_pengaduan');
            function toggleKlasifikasiLayanan () {
                if (klasifikasiSelect.value === '1') {
                    deskripsiLayanan.classList.add('d-none');
                    document.getElementById('deskripsi_layanan').value = '';
                    deskripsiPengaduan.classList.remove('d-none');
                } else {
                    deskripsiLayanan.classList.remove('d-none');
                    deskripsiPengaduan.classList.add('d-none');
                    document.getElementById('deskripsi_pengaduan').value = '';
                }
            }

            // Event listener untuk checkbox berkas
            berkasCheckbox.addEventListener('change', toggleBerkasFields);
            kelengkapanRadios.forEach(radio => radio.addEventListener('change', toggleKekuranganBerkas));
            klasifikasiSelect.addEventListener('change', toggleKlasifikasiLayanan);

            toggleBerkasFields(); // Inisialisasi tampilan berdasarkan status checkbox
            toggleKekuranganBerkas(); // Inisialisasi tampilan berdasarkan pilihan kelengkapan
            toggleKlasifikasiLayanan(); // Inisialisasi tampilan berdasarkan pilihan klasifikasi
        });
    </script>
</x-app>