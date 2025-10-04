<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    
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
                <small>
                    <i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!</i>
                </small>
                <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror" id="nama_instansi" name="nama_instansi" placeholder="Masukkan asal" value="{{ old('nama_instansi', $layananULT->nama_instansi) }}">
                @error('nama_instansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="jenislayananid" class="form-label">Jenis Layanan <span class="text-danger">*</span></label>
                <select class="form-select @error('jenislayananid') is-invalid @enderror" id="jenislayananid" name="jenislayananid">
                    <option value="">Pilih Jenis Layanan</option>
                    @foreach ($jenis_layanan as $item)
                        <option value="{{ $item->id }}" {{ old('jenislayananid', $layananULT->jenislayananid) == $item->id ? 'selected' : '' }}>{{ $item->nama_layanan }}</option>
                    @endforeach
                </select>
                @error('jenislayananid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="kategoripelaporid" class="form-label">Kategori Pelapor <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @error('kategoripelaporid') is-invalid @enderror" id="kategoripelaporid" name="kategoripelaporid">
                        <option value="">Pilih Kategori Pelapor</option>
                        @foreach ($kategori_pelapor as $item)
                            <option value="{{ $item->id }}" {{ old('kategoripelaporid', $layananULT->kategoripelaporid) == $item->id ? 'selected' : '' }}>{{ $item->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategoripelaporid')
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
            
            <div>
                <label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', \Carbon\Carbon::parse($layananULT->tanggal_masuk)->format('Y-m-d')) }}">
                @error('tanggal_masuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div id="konsultasi-wrapper" class="{{ old('jenislayananid', $layananULT->jenislayananid) === '1' ? 'd-none' : '' }}">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col" id="konsultasi_deskripsi_tindaklanjut_div">
                        <label for="konsultasi_deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                        <textarea class="form-control" id="konsultasi_deskripsi_tindaklanjut" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut', $layananULT->deskripsi_tindaklanjut) }}</textarea>
                    </div>
                    <div class="col" id="deskripsi_layanan">
                        <label for="deskripsi_layanan" class="form-label">Deskripsi Layanan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi_layanan') is-invalid @enderror" id="deskripsi_layanan" name="deskripsi_layanan" rows="4" placeholder="Deskripsi Layanan">{{ old('deskripsi_layanan', $layananULT->deskripsi_layanan) }}</textarea>
                        @error('deskripsi_layanan')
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
                <div class="{{ old('dokumen', $layananULT->dokumen) == 'YA' ? 'd-flex' : 'd-none' }} d-flex flex-column gap-3" id="berkasFields">
                    <div class="d-flex flex-column flex-md-row gap-3">
                        <div class="col">
                            <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', $layananULT->tanda_terima->nama_berkas ?? '') }}">
                            @error('nama_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col">
                            <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas', $layananULT->tanda_terima->jumlah_berkas ?? '') }}">
                            @error('jumlah_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex flex-column mt-3">
                        <label class="form-label">Kelengkapan <span class="text-danger">*</span></label>
                        <div class="d-flex">
                            <div class="form-check">
                                <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="kelengkapan" value="Lengkap" {{ old('kelengkapan', $layananULT->tanda_terima->kelengkapan ?? '') == 'Lengkap' ? 'checked' : '' }}>
                                <label class="form-check-label" for="kelengkapan">
                                    Lengkap
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan', $layananULT->tanda_terima->kelengkapan ?? '') == 'Tidak Lengkap' ? 'checked' : '' }}>
                                <label class="form-check-label" for="tidak_lengkap">
                                    Tidak Lengkap
                                </label>
                            </div>
                        </div>
                        @error('kelengkapan')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col {{ old('kelengkapan', $layananULT->tanda_terima->kelengkapan ?? '') === 'Tidak Lengkap' ? '' : 'd-none' }}" id="kekurangan_berkas">
                        <label for="kekurangan" class="form-label">Kekurangan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('kekurangan') is-invalid @enderror" id="kekurangan" name="kekurangan" rows="4" placeholder="Deskripsi Kekurangan">{{ old('kekurangan', $layananULT->tanda_terima->kekurangan ?? '') }}</textarea>
                        @error('kekurangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> 
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
                        <div class="mt-3">
                            <label for="signature-menyerahkan" class="form-label">Tanda Tangan Yang Menyerahkan <span class="text-danger">*</span></label>
                            <div style="border:1px solid #ccc; width:300px; height:200px;">
                                <canvas id="signature-pad-menyerahkan" width="300" height="200" style="width:100%;height:100%"></canvas>
                                <input type="hidden" name="signature-menyerahkan" id="signature-menyerahkan">
                            </div>
                            @error('signature-menyerahkan')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            <x-button type="button" class="btn btn-secondary btn-sm mt-2 clear-signature">Tanda Tangan Ulang</x-button>
                        </div>
                        <div class="mt-3">
                            <label for="signature-penerima" class="form-label">Tanda Tangan Penerima <span class="text-danger">*</span></label>
                            <div style="border:1px solid #ccc; width:300px; height:200px;">
                                <canvas id="signature-pad-penerima" width="300" height="200" style="width:100%;height:100%"></canvas>
                                <input type="hidden" name="signature-penerima" id="signature-penerima">
                            </div>
                            @error('signature-penerima')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            <x-button type="button" class="btn btn-secondary btn-sm mt-2 d-block ms-auto clear-signature">Tanda Tangan Ulang</x-button>
                        </div>
                    </div>
                </div>
            </div>

            <div id="pengaduan-wrapper" class="{{ old('jenislayananid', $layananULT->jenislayananid) === '1' ? '' : 'd-none' }}">
                <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                    <div class="col">
                        <label for="statuspengaduanid" class="form-label">Status Pengaduan <span class="text-danger">*</span></label>
                        <select class="form-select @error('statuspengaduanid') is-invalid @enderror" id="statuspengaduanid" name="statuspengaduanid">
                            <option value="">Pilih Status Pengaduan</option>
                            @foreach ($status_pengaduan as $item)
                                <option value="{{ $item->id }}" {{ old('statuspengaduanid', $layananULT->statuspengaduanid) == $item->id ? 'selected' : '' }}>{{ $item->nama_status_pengaduan }}</option>
                            @endforeach
                        </select>
                        @error('statuspengaduanid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="tanggal_pengaduan" class="form-label">Tanggal Pengaduan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_pengaduan') is-invalid @enderror" id="tanggal_pengaduan" name="tanggal_pengaduan" value="{{ old('tanggal_pengaduan', $layananULT->tanggal_pengaduan ? \Carbon\Carbon::parse($layananULT->tanggal_pengaduan)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                        @error('tanggal_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col {{ old('statuspengaduanid', $layananULT->statuspengaduanid) == '2' ? '' : 'd-none' }}" id="tanggal_tutup_div">
                        <label for="tanggal_penyelesaian_pengaduan" class="form-label">Tanggal Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_penyelesaian_pengaduan') is-invalid @enderror" id="tanggal_penyelesaian_pengaduan" name="tanggal_penyelesaian_pengaduan" value="{{ old('tanggal_penyelesaian_pengaduan', $layananULT->tanggal_penyelesaian_pengaduan ? \Carbon\Carbon::parse($layananULT->tanggal_penyelesaian_pengaduan)->format('Y-m-d') : '') }}">
                        @error('tanggal_penyelesaian_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                    <div class="col">
                        <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan', $layananULT->deskripsi_pengaduan) }}</textarea>
                        @error('deskripsi_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col {{ old('statuspengaduanid', $layananULT->statuspengaduanid) == '2' ? '' : 'd-none' }}" id="deskripsi_penyelesaian_pengaduan_div">
                        <label for="deskripsi_penyelesaian_pengaduan" class="form-label">Deskripsi Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi_penyelesaian_pengaduan') is-invalid @enderror" id="deskripsi_penyelesaian_pengaduan" name="deskripsi_penyelesaian_pengaduan" rows="4" placeholder="Deskripsi Penyelesaian Pengaduan">{{ old('deskripsi_penyelesaian_pengaduan', $layananULT->deskripsi_penyelesaian_pengaduan) }}</textarea>
                        @error('deskripsi_penyelesaian_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                    <div class="col">
                        <label for="statustindaklanjutid" class="form-label">Status Tindak Lanjut <span class="text-danger">*</span></label>
                        <select class="form-select @error('statustindaklanjutid') is-invalid @enderror" id="statustindaklanjutid" name="statustindaklanjutid">
                            <option value="">Pilih Status Tindak Lanjut</option>
                            @foreach ($status_tindaklanjut as $item)
                                <option value="{{ $item->id }}" {{ old('statustindaklanjutid', $layananULT->statustindaklanjutid) == $item->id ? 'selected' : '' }}>{{ $item->nama_status_tindaklanjut }}</option>
                            @endforeach
                        </select>
                        @error('statustindaklanjutid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col" id="tanggal_tindaklanjut_div">
                        <label for="tanggal_tindaklanjut" class="form-label">Tanggal Tindak Lanjut <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_tindaklanjut') is-invalid @enderror" id="tanggal_tindaklanjut_form" name="tanggal_tindaklanjut" value="{{ old('tanggal_tindaklanjut', $layananULT->tanggal_tindaklanjut ? \Carbon\Carbon::parse($layananULT->tanggal_tindaklanjut)->format('Y-m-d') : '') }}">
                        @error('tanggal_tindaklanjut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col" id="deskripsi_tindaklanjut_div">
                    <label for="deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_tindaklanjut') is-invalid @enderror" id="deskripsi_tindaklanjut" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut', $layananULT->deskripsi_tindaklanjut) }}</textarea>
                    @error('deskripsi_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
        document.addEventListener('DOMContentLoaded', function () {
            const canvasMenyerahkan = document.getElementById('signature-pad-menyerahkan');
            const canvasPenerima = document.getElementById('signature-pad-penerima');
            const inputMenyerahkan = document.getElementById('signature-menyerahkan');
            const inputPenerima = document.getElementById('signature-penerima');
            const berkasCheckbox = document.getElementById('berkas');

            // Load existing signatures if available
            const existingSignatureMenyerahkan = @json($layananULT->signature_menyerahkan ?? null);
            const existingSignaturePenerima = @json($layananULT->signature_penerima ?? null);

            let padMenyerahkan = null;
            let padPenerima = null;

            function resizeCanvas(canvas, pad) {
                if (!canvas) return;
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                const ctx = canvas.getContext('2d');
                ctx.scale(ratio, ratio);
                if (pad) pad.clear();
            }

            function loadSignature(pad, canvas, signature) {
                if (signature && pad) {
                    pad.fromDataURL(signature);
                }
            }

            if (canvasMenyerahkan) {
                padMenyerahkan = new SignaturePad(canvasMenyerahkan);
                resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                loadSignature(padMenyerahkan, canvasMenyerahkan, existingSignatureMenyerahkan);
                
                // Auto-save signature data when drawing
                padMenyerahkan.addEventListener('endStroke', function() {
                    if (inputMenyerahkan && !padMenyerahkan.isEmpty()) {
                        inputMenyerahkan.value = padMenyerahkan.toDataURL('image/png');
                    }
                });
            }
            if (canvasPenerima) {
                padPenerima = new SignaturePad(canvasPenerima);
                resizeCanvas(canvasPenerima, padPenerima);
                loadSignature(padPenerima, canvasPenerima, existingSignaturePenerima);
                
                // Auto-save signature data when drawing
                padPenerima.addEventListener('endStroke', function() {
                    if (inputPenerima && !padPenerima.isEmpty()) {
                        inputPenerima.value = padPenerima.toDataURL('image/png');
                    }
                });
            }

            // Expose a global helper to resize pads after sections become visible
            window.signaturePads = {
                resize: function() {
                    resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                    resizeCanvas(canvasPenerima, padPenerima);
                    loadSignature(padMenyerahkan, canvasMenyerahkan, existingSignatureMenyerahkan);
                    loadSignature(padPenerima, canvasPenerima, existingSignaturePenerima);
                }
            };
            window.addEventListener('resize', () => {
                resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                resizeCanvas(canvasPenerima, padPenerima);
            });

            // Clear signature buttons
            document.querySelectorAll('.clear-signature').forEach(btn => {
                btn.addEventListener('click', function () {
                    const container = btn.closest('.mt-3') || btn.parentElement;
                    const canvas = container ? container.querySelector('canvas') : null;
                    if (!canvas) return;

                    if (canvas.id === 'signature-pad-menyerahkan' && padMenyerahkan) {
                        padMenyerahkan.clear();
                        if (inputMenyerahkan) inputMenyerahkan.value = '';
                    } else if (canvas.id === 'signature-pad-penerima' && padPenerima) {
                        padPenerima.clear();
                        if (inputPenerima) inputPenerima.value = '';
                    }
                });
            });

            // Clear signatures when berkas is unchecked
            if (berkasCheckbox) {
                berkasCheckbox.addEventListener('change', function () {
                    if (!berkasCheckbox.checked) {
                        if (padMenyerahkan) padMenyerahkan.clear();
                        if (padPenerima) padPenerima.clear();
                        if (inputMenyerahkan) inputMenyerahkan.value = '';
                        if (inputPenerima) inputPenerima.value = '';
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const berkasCheckbox = document.getElementById('berkas');
            const berkasFields = document.getElementById('berkasFields');
            const kelengkapanRadios = document.getElementsByName('kelengkapan');
            const kekuranganBerkas = document.getElementById('kekurangan_berkas');

            function setDisabledInside(container, disabled) {
                if (!container) return;
                container.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = disabled;
                });
            }

            const jenisLayananSelect = document.getElementById('jenislayananid');
            const konsultasiWrapper = document.getElementById('konsultasi-wrapper');
            const pengaduanWrapper = document.getElementById('pengaduan-wrapper');

            // Show/hide Tanggal/Deskripsi Penyelesaian ketika Status Pengaduan = 2
            const statusPengaduanSelect = document.getElementById('statuspengaduanid');
            const tanggalTutupDiv = document.getElementById('tanggal_tutup_div');
            const tanggalPenyelesaianInput = document.getElementById('tanggal_penyelesaian_pengaduan');
            const deskripsiPenyelesaianDiv = document.getElementById('deskripsi_penyelesaian_pengaduan_div');
            
            function resetFields(container) {
                if (!container) return;
                container.querySelectorAll('input, textarea, select').forEach(el => {
                    if (el.type === 'checkbox' || el.type === 'radio') {
                        el.checked = false;
                    } else {
                        el.value = '';
                    }
                });
            }

            function updateStatusPengaduanVisibility() {
                if (!statusPengaduanSelect || !tanggalTutupDiv || !deskripsiPenyelesaianDiv) return;
                // Only show completion fields if jenislayananid = 1 AND statuspengaduanid = 2
                if (jenisLayananSelect.value === '1' && statusPengaduanSelect.value === '2') {
                    tanggalTutupDiv.classList.remove('d-none');
                    deskripsiPenyelesaianDiv.classList.remove('d-none');
                } else {
                    tanggalTutupDiv.classList.add('d-none');
                    deskripsiPenyelesaianDiv.classList.add('d-none');
                    if (tanggalPenyelesaianInput) tanggalPenyelesaianInput.value = '';
                    const ta = deskripsiPenyelesaianDiv.querySelector('textarea');
                    if (ta) ta.value = '';
                }
            }

            function toggleJenisLayanan() {
                if (!jenisLayananSelect || !konsultasiWrapper || !pengaduanWrapper) return;
                
                if (jenisLayananSelect.value === '1') {
                    // Show pengaduan-wrapper, hide konsultasi-wrapper
                    pengaduanWrapper.classList.remove('d-none');
                    konsultasiWrapper.classList.add('d-none');
                    setDisabledInside(pengaduanWrapper, false);
                    setDisabledInside(konsultasiWrapper, true);
                    // Don't reset on edit - preserve existing data
                    updateStatusPengaduanVisibility();
                } else {
                    // Show konsultasi-wrapper, hide pengaduan-wrapper (for any value other than '1')
                    konsultasiWrapper.classList.remove('d-none');
                    pengaduanWrapper.classList.add('d-none');
                    setDisabledInside(konsultasiWrapper, false);
                    setDisabledInside(pengaduanWrapper, true);
                    // Don't reset on edit - preserve existing data
                }
            }

            if (jenisLayananSelect) {
                jenisLayananSelect.addEventListener('change', toggleJenisLayanan);
                toggleJenisLayanan();
            }
            if (statusPengaduanSelect) {
                statusPengaduanSelect.addEventListener('change', function() {
                    updateStatusPengaduanVisibility();
                });
                updateStatusPengaduanVisibility();
            }

            // Berkas field toggle functions
            function toggleBerkasFields() {
                if (!berkasCheckbox || !berkasFields) return;
                if (berkasCheckbox.checked) {
                    berkasFields.classList.remove('d-none');
                    setDisabledInside(berkasFields, false);
                    // Resize signature pads when they become visible
                    if (window.signaturePads && typeof window.signaturePads.resize === 'function') {
                        window.signaturePads.resize();
                    } else {
                        window.dispatchEvent(new Event('resize'));
                    }
                    toggleKekuranganBerkas();
                } else {
                    berkasFields.classList.add('d-none');
                    // Don't reset fields on edit - preserve data for better UX
                    setDisabledInside(berkasFields, true);
                }
            }

            function toggleKekuranganBerkas() {
                const selected = Array.from(kelengkapanRadios || []).find(radio => radio.checked)?.value;
                const ta = document.getElementById('kekurangan');
                if (selected === 'Tidak Lengkap') {
                    if (kekuranganBerkas) kekuranganBerkas.classList.remove('d-none');
                    if (ta) ta.disabled = false;
                } else {
                    if (kekuranganBerkas) kekuranganBerkas.classList.add('d-none');
                    if (ta) ta.disabled = true;
                }
            }

            if (berkasCheckbox) {
                berkasCheckbox.addEventListener('change', toggleBerkasFields);
            }
            Array.from(kelengkapanRadios || []).forEach(radio => {
                radio.addEventListener('change', toggleKekuranganBerkas);
            });

            // Initialize display on load
            toggleBerkasFields();
            toggleKekuranganBerkas();
        });
    </script>
</x-app>