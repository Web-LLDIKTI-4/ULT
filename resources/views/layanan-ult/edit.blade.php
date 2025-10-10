<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('ult.update', $layananULT->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-4">
                @csrf
                @method('PUT')
                
                {{-- ===== INFORMASI DASAR ===== --}}
                <div>
                    <div class="d-flex flex-column flex-md-row gap-3">
                        <div class="col">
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
                        <div class="col">
                            <label for="kategoritamuid" class="form-label">Kategori Tamu <span class="text-danger">*</span></label>
                            <select class="form-select select2-single @error('kategoritamuid') is-invalid @enderror" id="kategoritamuid" name="kategoritamuid">
                                <option value="">Pilih Kategori Tamu</option>
                                @foreach ($kategori_tamu as $item)
                                    <option value="{{ $item->id }}" {{ old('kategoritamuid', $layananULT->kategoritamuid) == $item->id ? 'selected' : '' }}>{{ $item->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategoritamuid')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex flex-column flex-md-row gap-3 mt-3">
                        <div class="col">
                            <label for="nama" class="form-label">Nama Tamu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama lengkap" value="{{ old('nama', $layananULT->nama) }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col">
                            <label for="asal" class="form-label">Asal Tamu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('asal') is-invalid @enderror" id="asal" name="asal" placeholder="Masukkan asal" value="{{ old('asal', $layananULT->asal) }}">
                            <small class="text-muted d-block mb-1">
                                <i class="ti ti-info-circle me-1"></i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!
                            </small>
                            @error('asal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ===== LAYANAN & KLASIFIKASI ===== --}}
                <div>
                    <div class="d-flex flex-column flex-md-row gap-3">
                        <div class="col">
                            <x-select-multiple 
                                name="klasifikasi_layanan"
                                id="klasifikasi_layanan"
                                label="Klasifikasi Layanan"
                                placeholder="Pilih Klasifikasi Layanan"
                                :options="$klasifikasi_layanan->map(fn($item) => ['id' => $item->id, 'text' => $item->nama_klasifikasi])"
                                :selected="old('klasifikasi_layanan', $layananULT->klasifikasi_layanan->pluck('id')->toArray())"
                                :required="true"
                                :searchable="true"
                                :clearable="true"
                                theme-color="{{ $setting->theme_color ?? '#007bff' }}"
                                wrapper-class=""
                            />
                        </div>
                        <div class="col">
                            <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::parse($layananULT->tanggal)->format('Y-m-d')) }}">
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ===== DESKRIPSI & TIM KERJA ===== --}}
                <div>
                    <div class="d-flex flex-column gap-3">
                        <div class="col">
                            <label for="deskripsi_layanan" class="form-label">Deskripsi Layanan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi_layanan') is-invalid @enderror" id="deskripsi_layanan" name="deskripsi_layanan" rows="4" placeholder="Deskripsi Layanan">{{ old('deskripsi_layanan', $layananULT->deskripsi_layanan) }}</textarea>
                            @error('deskripsi_layanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col">
                            <x-select-multiple 
                                name="tim_kerja"
                                id="tim_kerja"
                                label="PIC Tim Kerja"
                                placeholder="Pilih PIC Tim Kerja"
                                :options="$tim_kerja->map(fn($item) => ['id' => $item->id, 'text' => $item->nama_tim])"
                                :selected="old('tim_kerja', $layananULT->tim_kerja->pluck('id')->toArray())"
                                :required="true"
                                :searchable="true"
                                :clearable="true"
                                theme-color="{{ $setting->theme_color ?? '#007bff' }}"
                                wrapper-class=""
                            />
                        </div>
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
                        <div class="col">
                            <label for="konsultasi_deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                            <textarea class="form-control" id="konsultasi_deskripsi_tindaklanjut" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut', $layananULT->deskripsi_tindaklanjut) }}</textarea>
                        </div>
                    </div>
                </div>
                {{-- ===== KHUSUS PENGADUAN ===== --}}
                <div class="{{ old('jenislayananid', $layananULT->jenislayananid) == '1' ? '' : 'd-none' }}" id="pengaduan-wrapper">
                    <div class="d-flex flex-column gap-3">
                        <div class="col">
                            <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan', $layananULT->deskripsi_pengaduan) }}</textarea>
                            @error('deskripsi_pengaduan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                        {{-- Bagian Penyelesaian Pengaduan (Conditional) --}}
                        <div class="d-flex flex-column gap-3 {{ old('statuspengaduanid', $layananULT->statuspengaduanid) == '2' ? '' : 'd-none' }}" id="penyelesaian-pengaduan-section">
                            <div class="col">
                                <label for="tanggal_penyelesaian_pengaduan" class="form-label">Tanggal Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_penyelesaian_pengaduan') is-invalid @enderror" id="tanggal_penyelesaian_pengaduan" name="tanggal_penyelesaian_pengaduan" value="{{ old('tanggal_penyelesaian_pengaduan', $layananULT->tanggal_penyelesaian_pengaduan ? \Carbon\Carbon::parse($layananULT->tanggal_penyelesaian_pengaduan)->format('Y-m-d') : '') }}">
                                @error('tanggal_penyelesaian_pengaduan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="deskripsi_penyelesaian_pengaduan" class="form-label">Deskripsi Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('deskripsi_penyelesaian_pengaduan') is-invalid @enderror" id="deskripsi_penyelesaian_pengaduan" name="deskripsi_penyelesaian_pengaduan" rows="4" placeholder="Deskripsi Penyelesaian Pengaduan">{{ old('deskripsi_penyelesaian_pengaduan', $layananULT->deskripsi_penyelesaian_pengaduan) }}</textarea>
                                @error('deskripsi_penyelesaian_pengaduan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Bukti Penyelesaian --}}
                    <div class="mt-3">
                        <div class="form-check {{ old('statuspengaduanid', $layananULT->statuspengaduanid) == '2' ? '' : 'd-none' }}" id="checkbox_sertakan_file_penyelesaian_div">
                            <input type="checkbox" class="form-check-input" id="check_file_penyelesaian" name="checkbox_file_penyelesaian" value="1" {{ old('checkbox_file_penyelesaian') || $layananULT->file_penyelesaian_list->count() > 0 ? 'checked' : '' }}>
                            <label for="check_file_penyelesaian" class="form-check-label">
                                <i class="ti ti-file-upload me-1"></i>Sertakan Bukti Penyelesaian Pengaduan
                            </label>
                        </div>

                        <div class="mt-3 {{ old('checkbox_file_penyelesaian') || $layananULT->file_penyelesaian_list->count() > 0 ? '' : 'd-none' }}" id="file_penyelesaian_div">
                            <div id="multiple_file_penyelesaian_wrapper">
                                <label class="form-label">Bukti File Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                                <div class="bukti-tindaklanjut-file-group mb-2 d-flex align-items-center gap-2">
                                    <input type="file" class="form-control @error('file_penyelesaian_list.0') is-invalid @enderror" name="file_penyelesaian_list[]" placeholder="Masukkan file penyelesaian pengaduan">
                                    <button type="button" class="btn btn-danger btn-sm d-none remove-file_penyelesaian"><i class="ti ti-x"></i></button>
                                </div>
                                @error('file_penyelesaian_list.*')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                @if($layananULT->file_penyelesaian_list && $layananULT->file_penyelesaian_list->count())
                                    <div class="mt-2">
                                        <small class="text-muted d-block mb-1">File Tersimpan (centang untuk hapus saat simpan):</small>
                                        <ul class="mb-0 small list-unstyled" id="existing_penyelesaian_list">
                                            @foreach($layananULT->file_penyelesaian_list as $file)
                                                <li class="mb-1 d-flex align-items-center gap-2 existing-file-item">
                                                    <label class="m-0 d-flex align-items-center gap-2">
                                                        <input type="checkbox" class="delete-penyelesaian-checkbox" name="delete_penyelesaian_ids[]" value="{{ $file->id }}">
                                                        <span>{{ $file->nama_file }}</span>
                                                    </label>
                                                    <a class="text-decoration-underline" target="_blank" href="{{ asset('storage/dokumen-file-penyelesaian/'.$file->nama_file) }}">Lihat</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <small class="text-muted" id="delete_all_penyelesaian_notice" style="display:none;">Semua file akan dihapus.</small>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-success btn-sm mb-3" id="add_file_penyelesaian">
                                <i class="ti ti-plus"></i> Tambah File
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- ===== BERKAS & DOKUMEN ===== --}}
                <div>
                    <h6 class="text-secondary mb-3 border-bottom pb-2">
                        <i class="ti ti-file-text me-2"></i>Berkas & Dokumen
                        <small class="text-muted ms-2 fw-normal">Centang jika tamu mengajukan berkas</small>
                    </h6>
                    <div class="form-check mb-3">
                        <input class="form-check-input" name="dokumen" type="checkbox" value="YA" id="berkas" {{ old('dokumen', $layananULT->dokumen) == 'YA' ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="berkas">
                            <i class="ti ti-file-plus me-1"></i>Mengajukan Berkas
                        </label>
                    </div>
                    
                    <div class="{{ old('dokumen', $layananULT->dokumen) == 'YA' ? '' : 'd-none' }} mt-3" id="berkasFields">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', $layananULT->nama_berkas) }}" placeholder="Contoh: Transkrip Nilai">
                                @error('nama_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas', $layananULT->jumlah_berkas) }}" placeholder="Contoh: 5" min="1">
                                @error('jumlah_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Kelengkapan Berkas <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="kelengkapan" value="Lengkap" {{ old('kelengkapan', $layananULT->kelengkapan) == 'Lengkap' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success fw-bold" for="kelengkapan">
                                        <i class="ti ti-circle-check me-1"></i>Lengkap
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan', $layananULT->kelengkapan) == 'Tidak Lengkap' ? 'checked' : '' }}>
                                    <label class="form-check-label text-warning fw-bold" for="tidak_lengkap">
                                        <i class="ti ti-alert-circle me-1"></i>Tidak Lengkap
                                    </label>
                                </div>
                            </div>
                            @error('kelengkapan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="{{ old('kelengkapan', $layananULT->kelengkapan) === 'Tidak Lengkap' ? '' : 'd-none' }} mb-3" id="kekurangan_berkas">
                            <label for="kekurangan" class="form-label">Kekurangan Berkas <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('kekurangan') is-invalid @enderror" id="kekurangan" name="kekurangan" rows="3" placeholder="Sebutkan berkas apa saja yang masih kurang atau tidak sesuai">{{ old('kekurangan', $layananULT->kekurangan) }}</textarea>
                            @error('kekurangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Tanda Tangan --}}
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <label for="signature-menyerahkan" class="form-label">Tanda Tangan Yang Menyerahkan <span class="text-danger">*</span></label>
                                    <small class="text-muted d-block mb-2">Tanda tangan tamu yang menyerahkan berkas</small>
                                    @error('signature-menyerahkan')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                    <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:200px; background:#f8f9fa; position:relative; cursor:crosshair;">
                                        <canvas id="signature-pad-menyerahkan" width="400" height="200" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                                        <input type="hidden" name="signature-menyerahkan" id="signature-menyerahkan">
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                        <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <label for="signature-penerima" class="form-label">Tanda Tangan Penerima <span class="text-danger">*</span></label>
                                    <small class="text-muted d-block mb-2">Tanda tangan petugas yang menerima berkas</small>
                                    @error('signature-penerima')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                    <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:200px; background:#f8f9fa; position:relative; cursor:crosshair;">
                                        <canvas id="signature-pad-penerima" width="400" height="200" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                                        <input type="hidden" name="signature-penerima" id="signature-penerima">
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                        <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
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
                    // Get the closest parent container for this signature pad
                    const signatureContainer = btn.closest('.col-md-6');
                    if (!signatureContainer) return;
                    
                    const canvas = signatureContainer.querySelector('canvas');
                    if (!canvas) return;

                    // Clear the appropriate signature pad based on canvas ID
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
            const jenisLayananSelect = document.getElementById('jenislayananid');
            const pengaduanWrapper = document.getElementById('pengaduan-wrapper');
            const statusPengaduanSelect = document.getElementById('statuspengaduanid');
            const penyelesaianPengaduanSection = document.getElementById('penyelesaian-pengaduan-section');
            const checkboxSertakanFilePenyelesaianDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
            const checkFilePenyelesaian = document.getElementById('check_file_penyelesaian');
            const filePenyelesaianDiv = document.getElementById('file_penyelesaian_div');
            
            function setDisabledInside(container, disabled) {
                if (!container) return;
                container.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = disabled;
                });
            }

            function updateJenisLayanan() {
                if (!jenisLayananSelect || !pengaduanWrapper) return;
                
                if (jenisLayananSelect.value === '1') {
                    // Show pengaduan wrapper for Pengaduan
                    pengaduanWrapper.classList.remove('d-none');
                    setDisabledInside(pengaduanWrapper, false);
                    updateStatusPengaduanVisibility();
                } else {
                    // Hide pengaduan wrapper for other types (Konsultasi, etc.)
                    pengaduanWrapper.classList.add('d-none');
                    setDisabledInside(pengaduanWrapper, true);
                }
            }

            function updateStatusPengaduanVisibility() {
                if (!statusPengaduanSelect || !penyelesaianPengaduanSection || !checkboxSertakanFilePenyelesaianDiv) return;
                
                // Only show completion fields if jenislayananid = 1 AND statuspengaduanid = 2
                if (jenisLayananSelect.value === '1' && statusPengaduanSelect.value === '2') {
                    penyelesaianPengaduanSection.classList.remove('d-none');
                    checkboxSertakanFilePenyelesaianDiv.classList.remove('d-none');
                } else {
                    penyelesaianPengaduanSection.classList.add('d-none');
                    checkboxSertakanFilePenyelesaianDiv.classList.add('d-none');
                    if (filePenyelesaianDiv) filePenyelesaianDiv.classList.add('d-none');
                    if (checkFilePenyelesaian) checkFilePenyelesaian.checked = false;
                }
            }

            function updateFilePenyelesaianVisibility() {
                if (!checkFilePenyelesaian || !filePenyelesaianDiv) return;
                
                if (checkFilePenyelesaian.checked && jenisLayananSelect.value === '1' && statusPengaduanSelect.value === '2') {
                    filePenyelesaianDiv.classList.remove('d-none');
                } else {
                    filePenyelesaianDiv.classList.add('d-none');
                }
            }

            if (jenisLayananSelect) {
                jenisLayananSelect.addEventListener('change', updateJenisLayanan);
                updateJenisLayanan();
            }

            if (statusPengaduanSelect) {
                statusPengaduanSelect.addEventListener('change', updateStatusPengaduanVisibility);
                updateStatusPengaduanVisibility();
            }

            if (checkFilePenyelesaian) {
                checkFilePenyelesaian.addEventListener('change', updateFilePenyelesaianVisibility);
                updateFilePenyelesaianVisibility();
            }

            // Handle multiple file inputs for penyelesaian
            const addFilePenyelesaianBtn = document.getElementById('add_file_penyelesaian');
            const multipleFilePenyelesaianWrapper = document.getElementById('multiple_file_penyelesaian_wrapper');

            if (addFilePenyelesaianBtn && multipleFilePenyelesaianWrapper) {
                addFilePenyelesaianBtn.addEventListener('click', function() {
                    const group = multipleFilePenyelesaianWrapper.querySelector('.bukti-tindaklanjut-file-group');
                    if (!group) return;
                    const newGroup = group.cloneNode(true);
                    const input = newGroup.querySelector('input');
                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    const removeBtn = newGroup.querySelector('.remove-file_penyelesaian');
                    if (removeBtn) removeBtn.classList.remove('d-none');
                    multipleFilePenyelesaianWrapper.appendChild(newGroup);
                });

                multipleFilePenyelesaianWrapper.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-file_penyelesaian') || e.target.closest('.remove-file_penyelesaian')) {
                        const group = e.target.closest('.bukti-tindaklanjut-file-group');
                        if (group && multipleFilePenyelesaianWrapper.querySelectorAll('.bukti-tindaklanjut-file-group').length > 1) {
                            group.remove();
                        }
                    }
                });
            }

            // Berkas field toggle functions
            const berkasCheckbox = document.getElementById('berkas');
            const berkasFields = document.getElementById('berkasFields');
            const kelengkapanRadios = document.getElementsByName('kelengkapan');
            const kekuranganBerkas = document.getElementById('kekurangan_berkas');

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
