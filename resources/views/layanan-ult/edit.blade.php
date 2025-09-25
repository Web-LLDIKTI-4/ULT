<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>
    <x-slot:breadcrumb>Edit Data</x-slot:breadcrumb>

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
        <form action="{{ route('ult.update', $layananULT->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div>
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama lengkap" value="{{ old('nama', $layananULT->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="nama_instansi" class="form-label">Asal / Nama PT / Instansi <span class="text-danger">*</span></label>
                <br />
                <small><i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!</i></small>
                <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror" id="nama_instansi" name="nama_instansi" placeholder="Masukkan asal" value="{{ old('nama_instansi', $layananULT->nama_instansi) }}">
                @error('nama_instansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="perihal" class="form-label">Perihal <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" placeholder="Masukkan perihal" value="{{ old('perihal', $layananULT->perihal) }}">
                @error('perihal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="tanggal" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $layananULT->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="klasifikasilayananid" class="form-label">Klasifikasi Layanan <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
                        <option value="">Pilih Klasifikasi Layanan</option>
                        @foreach ($klasifikasi_layanan as $klasifikasi)
                            <option value="{{ $klasifikasi->id }}" {{ old('klasifikasilayananid', $layananULT->klasifikasilayananid) == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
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
                            <option value="{{ $tim->id }}" {{ old('timkerjaid', $layananULT->timkerjaid) == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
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
                    <textarea class="form-control" id="bukti_tindaklanjut" name="bukti_tindaklanjut" rows="4" placeholder="Bukti Tindak Lanjut">{{ old('bukti_tindaklanjut', $layananULT->bukti_tindaklanjut) }}</textarea>
                </div>
                <div class="col {{ $layananULT->klasifikasilayananid == 1 ? 'd-none' : '' }}" id="deskripsi_layanan">
                    <label for="deskripsi_layanan" class="form-label">Deskripsi Layanan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_layanan') is-invalid @enderror" id="deskripsi_layanan" name="deskripsi_layanan" rows="4" placeholder="Deskripsi Layanan">{{ old('deskripsi_layanan', $layananULT->deskripsi_layanan) }}</textarea>
                    @error('deskripsi_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col {{ $layananULT->klasifikasilayananid == 1 ? '' : 'd-none' }}" id="deskripsi_pengaduan">
                    <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan', $layananULT->deskripsi_pengaduan) }}</textarea>
                    @error('deskripsi_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check">
                <input class="form-check-input" name="dokumen" type="checkbox" value="YA" id="berkas" {{ old('dokumen', $layananULT->dokumen) == 'YA' ? 'checked' : '' }}>
                <label class="form-check-label" for="berkas">Mengajukan Berkas</label>
            </div>
            <div class="d-none d-flex flex-column gap-3" id="berkasFields">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', optional($layananULT->tanda_terima)->nama_berkas) }}">
                        @error('nama_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas', optional($layananULT->tanda_terima)->jumlah_berkas) }}">
                        @error('jumlah_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex flex-column mt-3">
                    <label class="form-label">Kelengkapan <span class="text-danger">*</span></label>
                    <div class="d-flex">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="kelengkapan" value="Lengkap" {{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) == 'Lengkap' ? 'checked' : '' }}>
                            <label class="form-check-label" for="kelengkapan">
                                Lengkap
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) == 'Tidak Lengkap' ? 'checked' : '' }}>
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
                    <textarea class="form-control" id="kekurangan" name="kekurangan" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('kekurangan', optional($layananULT->tanda_terima)->kekurangan) }}</textarea>
                </div>
                <div class="mt-3">
                    @if($layananULT->signature)
                        <div class="mb-2">
                            <label class="form-label d-block">Tanda Tangan Sebelumnya</label>
                            <div style="border:1px solid #eee; width:300px; height:200px; display:flex; align-items:center; justify-content:center; background:#fafafa;">
                                <img src="{{ $layananULT->signature }}" alt="Tanda Tangan Sebelumnya" style="max-width:280px; max-height:180px; object-fit:contain;" />
                            </div>
                        </div>
                    @endif
                    <label for="kekurangan" class="form-label">Tanda Tangan (Kosongkan jika tidak diubah)</label>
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
                <x-button id="update-btn" type="submit" class="btn-primary ms-auto d-block" component_type="loading">
                    <i class="ti ti-check me-1"></i> Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('ult.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i> Kembali
                </x-button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script>
        const canvas = document.getElementById("signature-pad");
        const signaturePad = new SignaturePad(canvas);
        document.getElementById("clear-btn")?.addEventListener("click", function () {
            signaturePad.clear();
            document.getElementById("signature").value = '';
        });
        const formUlt = document.querySelector('form[action="{{ route('ult.update', $layananULT->id) }}"]');
        if (formUlt) {
            formUlt.addEventListener('submit', function(e){
                if (!signaturePad.isEmpty()) {
                    document.getElementById("signature").value = signaturePad.toDataURL("image/png");
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const berkasCheckbox = document.getElementById('berkas');
            const berkasFields = document.getElementById('berkasFields');
            const kelengkapanRadios = document.getElementsByName('kelengkapan');
            const kekuranganBerkas = document.getElementById('kekurangan_berkas');
            const klasifikasiSelect = document.getElementById('klasifikasilayananid');
            const deskripsiLayanan = document.getElementById('deskripsi_layanan');
            const deskripsiPengaduan = document.getElementById('deskripsi_pengaduan');

            function toggleBerkasFields() {
                if (berkasCheckbox.checked) {
                    berkasFields.classList.remove('d-none');
                } else {
                    berkasFields.classList.add('d-none');
                    document.getElementById('nama_berkas').value = '';
                    document.getElementById('jumlah_berkas').value = '';
                    kelengkapanRadios.forEach(radio => radio.checked = false);
                    kekuranganBerkas.classList.add('d-none');
                    document.getElementById('kekurangan').value = '';
                }
            }
            function toggleKekuranganBerkas() {
                const selectedValue = Array.from(kelengkapanRadios).find(radio => radio.checked)?.value;
                if (selectedValue === 'Tidak Lengkap') {
                    kekuranganBerkas.classList.remove('d-none');
                } else {
                    kekuranganBerkas.classList.add('d-none');
                    document.getElementById('kekurangan').value = '';
                }
            }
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

            berkasCheckbox.addEventListener('change', toggleBerkasFields);
            kelengkapanRadios.forEach(radio => radio.addEventListener('change', toggleKekuranganBerkas));
            klasifikasiSelect.addEventListener('change', toggleKlasifikasiLayanan);

            // Init states
            toggleBerkasFields();
            toggleKekuranganBerkas();
            toggleKlasifikasiLayanan();

            // If existing data has dokumen YA show fields
            if ('{{ old('dokumen', $layananULT->dokumen) }}' === 'YA') {
                berkasFields.classList.remove('d-none');
            }
            // If existing kelengkapan Tidak Lengkap show kekurangan
            if ('{{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) }}' === 'Tidak Lengkap') {
                kekuranganBerkas.classList.remove('d-none');
            }
        });
    </script>
</x-app>