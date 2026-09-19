<x-app>
    <x-slot:title>Edit Data</x-slot:title>
                
    <x-alert />
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                <strong>Gagal!</strong> Ada beberapa masalah dengan input Anda.
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif
    <div class="card p-3">
        <form action="{{ route('ult.update', $layananULT->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-4">
            @csrf
            @method('PUT')
            
            {{-- ===== INFORMASI DASAR ===== --}}
            <div>
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="jenislayananid" class="form-label">Jenis Layanan <span class="text-danger">*</span></label>
                        <select class="form-select select2-single @error('jenislayananid') is-invalid @enderror" id="jenislayananid" name="jenislayananid">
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
                        <input type="datetime-local" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::parse($layananULT->tanggal)->format('Y-m-d\TH:i')) }}">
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
                        <select class="form-select select2-single @error('statustindaklanjutid') is-invalid @enderror" id="statustindaklanjutid" name="statustindaklanjutid">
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
                        <label for="konsultasi_deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi_tindaklanjut') is-invalid @enderror" id="konsultasi_deskripsi_tindaklanjut" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut', $layananULT->deskripsi_tindaklanjut) }}</textarea>
                        @error('deskripsi_tindaklanjut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                        <select class="form-select select2-single @error('statuspengaduanid') is-invalid @enderror" id="statuspengaduanid" name="statuspengaduanid">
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
                    </div>
                </div>

                {{-- Bukti Penyelesaian --}}
                {{-- Form Upload File Penyelesaian --}}
                {{-- Checkbox untuk File Penyelesaian (muncul jika status = 2) --}}
                <div class="mt-3">
                    <div class="{{ old('statuspengaduanid', $layananULT->statuspengaduanid) == '2' ? '' : 'd-none' }}" id="checkbox_sertakan_file_penyelesaian_div">
                        <div class="form-check mb-3">
                            <input type="checkbox" 
                                class="form-check-input" 
                                id="sertakan_file_penyelesaian" 
                                name="sertakan_file_penyelesaian" 
                                value="YA" 
                                {{ old('sertakan_file_penyelesaian', $layananULT->file_penyelesaian_list && $layananULT->file_penyelesaian_list->count() > 0) ? 'checked' : '' }}>
                            <label for="sertakan_file_penyelesaian" class="form-check-label">
                                <i class="ti ti-file-upload me-1"></i>Sertakan File Penyelesaian Pengaduan
                            </label>
                        </div>
                    </div>
                    <div class="{{ old('sertakan_file_penyelesaian', $layananULT->file_penyelesaian_list && $layananULT->file_penyelesaian_list->count() > 0) ? '' : 'd-none' }}" id="file_penyelesaian_div">
                        <div class="card border-info">
                            <div class="card-header bg-light-info">
                                <h6 class="card-title mb-0">
                                    <i class="ti ti-file-check me-2"></i>Upload File Penyelesaian Pengaduan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="multiple_file_penyelesaian_wrapper">
                                    <div class="file-penyelesaian-group mb-2 d-flex align-items-center gap-2">
                                        <input type="file" 
                                            class="form-control @error('file_penyelesaian_list.0') is-invalid @enderror" 
                                            name="file_penyelesaian_list[]" 
                                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <button type="button" class="btn btn-danger btn-sm d-none remove-file_penyelesaian">
                                            <i class="ti ti-x"></i>
                                        </button>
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
                                                        <a class="text-decoration-underline" target="_blank" href="{{ asset('storage/'.$file->path_file) }}">Lihat</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                            <small class="text-muted" id="delete_all_penyelesaian_notice" style="display:none;">Semua file akan dihapus.</small>
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-info btn-sm" id="add_file_penyelesaian">
                                    <i class="ti ti-plus"></i> Tambah File
                                </button>
                                <small class="text-muted d-block mt-2">
                                    <i class="ti ti-info-circle me-1"></i>Format yang didukung: jpg,jpeg,png,pdf,doc,docx,zip
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- ===== BERKAS & DOKUMEN ===== --}}
            
            <div>
                <h6 class="text-secondary mb-3 border-bottom pb-2">
                    <i class="ti ti-file-text me-2"></i>Berkas & Dokumen
                    <small class="text-muted ms-2 fw-normal">penerimaan / penyerahan berkas</small>
                </h6>
                @php
                    $jenisKonsultasi = ['2', '5', '6'];
                    $isKonsultasi = in_array((string) old('jenislayananid', $layananULT->jenislayananid), $jenisKonsultasi, true);
                @endphp

                {{-- Slot petugas penerima di luar berkas: dipakai saat jenis layanan konsultasi --}}
                <div class="{{ $isKonsultasi ? '' : 'd-none' }}" id="petugas-penerima-outer">
                    @if ($isKonsultasi)
                        @include('layanan-ult.partials.petugas-penerima-field', ['petugas_penerima' => $petugas_penerima, 'selected' => old('petugas_penerima', $layananULT->petugas_penerima)])
                    @endif
                </div>

                <div class="{{ $isKonsultasi ? 'd-none' : '' }}" id="berkas-checkbox-wrapper">
                <div class="form-check mb-3">
                    <input class="form-check-input" name="dokumen" type="checkbox" value="YA" id="berkas" {{ old('dokumen', $layananULT->dokumen) == 'YA' ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold" for="berkas">
                        <i class="ti ti-file-plus me-1"></i>Penerimaan / Penyerahan Berkas
                    </label>
                </div>

                <div class="{{ old('dokumen', $layananULT->dokumen) == 'YA' ? '' : 'd-none' }} mt-3" id="berkasFields">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', optional($layananULT->tanda_terima)->nama_berkas) }}" placeholder="Contoh: Transkrip Nilai">
                            @error('nama_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="jumlah_berkas" class="form-label">Jumlah Berkas <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah_berkas') is-invalid @enderror" id="jumlah_berkas" name="jumlah_berkas" value="{{ old('jumlah_berkas', optional($layananULT->tanda_terima)->jumlah_berkas) }}" placeholder="Contoh: 5" min="1">
                            @error('jumlah_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="konsultasi_deskripsi_tindaklanjut" class="form-label">Lampiran</label>
                        <textarea class="form-control @error('lampiran') is-invalid @enderror" id="konsultasi_lampiran" name="lampiran" rows="4" placeholder="Lampiran">{{ old('lampiran', optional($layananULT->tanda_terima)->lampiran) }}</textarea>
                        @error('lampiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kelengkapan Berkas <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="kelengkapan" value="Lengkap" {{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) == 'Lengkap' ? 'checked' : '' }}>
                                <label class="form-check-label text-success fw-bold" for="kelengkapan">
                                    <i class="ti ti-circle-check me-1"></i>Lengkap
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('kelengkapan') is-invalid @enderror" type="radio" name="kelengkapan" id="tidak_lengkap" value="Tidak Lengkap" {{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) == 'Tidak Lengkap' ? 'checked' : '' }}>
                                <label class="form-check-label text-warning fw-bold" for="tidak_lengkap">
                                    <i class="ti ti-alert-circle me-1"></i>Tidak Lengkap
                                </label>
                            </div>
                        </div>
                        @error('kelengkapan')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="{{ old('kelengkapan', optional($layananULT->tanda_terima)->kelengkapan) === 'Tidak Lengkap' ? '' : 'd-none' }} mb-3" id="kekurangan_berkas">
                        <label for="kekurangan" class="form-label">Kekurangan Berkas <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('kekurangan') is-invalid @enderror" id="kekurangan" name="kekurangan" rows="3" placeholder="Sebutkan berkas apa saja yang masih kurang atau tidak sesuai">{{ old('kekurangan', optional($layananULT->tanda_terima)->kekurangan) }}</textarea>
                        @error('kekurangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Slot petugas penerima di dalam berkas: dipakai saat jenis layanan non-konsultasi --}}
                    <div id="petugas-penerima-inner">
                        @unless ($isKonsultasi)
                            @include('layanan-ult.partials.petugas-penerima-field', ['petugas_penerima' => $petugas_penerima, 'selected' => old('petugas_penerima', $layananULT->petugas_penerima)])
                        @endunless
                    </div>

                    {{-- Tanda Tangan --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" name="signature_otomatis_tamu" type="checkbox" value="YA" id="ttd_tamu" {{ old('signature_otomatis_tamu', $layananULT->signature_otomatis_tamu) == 'YA' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="ttd_tamu">
                                    <i class="ti ti-signature me-1"></i> Tanda Tangan Otomatis Untuk Tamu
                                </label>
                            </div>
                            <div class="alert alert-info d-flex align-items-center mt-2" role="alert">
                                <i class="ti ti-info-circle align-self-center fs-5 me-2"></i>
                                <small>Jika Di Cek Maka Tanda Tangan Akan Terisi Otomatis Dengan Data Dari Sistem.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" name="signature_otomatis_petugas" type="checkbox" value="YA" id="ttd_petugas" {{ old('signature_otomatis_petugas', $layananULT->signature_otomatis_petugas) == 'YA' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="ttd_petugas">
                                    <i class="ti ti-signature me-1"></i> Tanda Tangan Otomatis Untuk Petugas
                                </label>
                            </div>
                            <div class="alert alert-info d-flex align-items-center mt-2" role="alert">
                                <i class="ti ti-info-circle align-self-center fs-5 me-2"></i>
                                <small>Jika Di Cek Maka Tanda Tangan Akan Terisi Otomatis Dengan Data Dari Sistem.</small>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3" id="signature-row">
                        <div class="col-md-6" id="signature-tamu-container">
                            <div class="border rounded p-3">
                                <label for="signature-menyerahkan" class="form-label">Tanda Tangan Tamu <span class="text-danger">*</span></label>
                                @error('signature-menyerahkan')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                
                                @if($layananULT->signature_tamu && $layananULT->signature_otomatis_tamu != 'YA')
                                    <div class="mb-2 p-2 border rounded bg-light" id="preview-signature-menyerahkan">
                                        <small class="text-muted d-block mb-1"><i class="ti ti-info-circle me-1"></i>Tanda tangan sebelumnya:</small>
                                        <img src="{{ $layananULT->signature_tamu }}" alt="Signature" style="max-width: 200px; max-height: 100px; border: 1px solid #ddd; border-radius: 4px;">
                                        <div class="mt-1">
                                            <small class="text-muted">Gambar ulang jika ingin mengubah</small>
                                        </div>
                                    </div>
                                @endif
                                
                                <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:300px; background:#f8f9fa; position:relative; cursor:crosshair;">
                                    <canvas id="signature-pad-menyerahkan" width="300" height="300" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                                    <input type="hidden" name="signature-tamu" id="signature-menyerahkan" value="{{ old('signature-tamu', $layananULT->signature_tamu) }}">
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                    <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6" id="signature-petugas-container">
                            <div class="border rounded p-3">
                                <label for="signature-penerima" class="form-label">Tanda Tangan Petugas <span class="text-danger">*</span></label>
                                @error('signature-petugas')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                
                                @if($layananULT->signature_petugas && $layananULT->signature_otomatis_petugas != 'YA')
                                    <div class="mb-2 p-2 border rounded bg-light" id="preview-signature-penerima">
                                        <small class="text-muted d-block mb-1"><i class="ti ti-info-circle me-1"></i>Tanda tangan sebelumnya:</small>
                                        <img src="{{ $layananULT->signature_petugas }}" alt="Signature" style="max-width: 200px; max-height: 100px; border: 1px solid #ddd; border-radius: 4px;">
                                        <div class="mt-1">
                                            <small class="text-muted">Gambar ulang jika ingin mengubah</small>
                                        </div>
                                    </div>
                                @endif
                                
                                <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:300px; background:#f8f9fa; position:relative; cursor:crosshair;">
                                    <canvas id="signature-pad-penerima" width="300" height="300" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                                    <input type="hidden" name="signature-petugas" id="signature-penerima" value="{{ old('signature-petugas', $layananULT->signature_petugas) }}">
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                    <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('ult.index') }}" />
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        // Jenis layanan konsultasi: tanpa penerimaan/penyerahan berkas
        const JENIS_KONSULTASI = @json($jenisKonsultasi);

        const SELECT2_SINGLE_OPTIONS = {
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: function() {
                const placeholder = $(this).data('placeholder') || $(this).find('option:first').text();
                return placeholder === '' ? 'Pilih...' : placeholder;
            },
            allowClear: true,
            escapeMarkup: function(markup) {
                return markup;
            },
            language: {
                noResults: function() {
                    return "Tidak ada hasil ditemukan";
                },
                searching: function() {
                    return "Mencari...";
                }
            }
        };

        // ============================================
        // GLOBAL SIGNATURE PAD CONFIGURATION
        // ============================================
        let padMenyerahkan = null;
        let padPenerima = null;

        function resizeCanvas(canvas, pad) {
            if (!canvas) return;
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const rect = canvas.getBoundingClientRect();
            
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            
            if (pad) {
                pad.clear();
                // Redraw with proper scaling
                const data = pad.toData();
                if (data.length > 0) {
                    pad.fromData(data);
                }
            }
        }

        function initializeSignaturePads() {
            console.log('Initializing signature pads...');
            
            const canvasMenyerahkan = document.getElementById('signature-pad-menyerahkan');
            const canvasPenerima = document.getElementById('signature-pad-penerima');
            const inputMenyerahkan = document.getElementById('signature-menyerahkan');
            const inputPenerima = document.getElementById('signature-penerima');

            // Load existing signatures if available
            const existingSignatureMenyerahkan = @json($layananULT->signature_tamu ?? null);
            const existingSignaturePenerima = @json($layananULT->signature_petugas ?? null);

            // Initialize signature pad for "menyerahkan" if not already initialized
            if (canvasMenyerahkan && !padMenyerahkan) {
                console.log('Creating signature pad menyerahkan...');
                
                // Force canvas dimensions
                canvasMenyerahkan.style.width = '100%';
                canvasMenyerahkan.style.height = '300px';
                canvasMenyerahkan.width = 300;
                canvasMenyerahkan.height = 300;
                
                padMenyerahkan = new SignaturePad(canvasMenyerahkan, {
                    backgroundColor: 'rgba(255, 255, 255, 0)',
                    penColor: 'rgb(0, 0, 0)',
                    minWidth: 0.5,
                    maxWidth: 2.5,
                    throttle: 16,
                    minDistance: 5
                });
                
                // Load existing signature if available
                if (existingSignatureMenyerahkan) {
                    padMenyerahkan.fromDataURL(existingSignatureMenyerahkan);
                }
                
                // Test if canvas is working
                setTimeout(() => {
                    if (padMenyerahkan) {
                        resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                        if (existingSignatureMenyerahkan) {
                            padMenyerahkan.fromDataURL(existingSignatureMenyerahkan);
                        }
                        console.log('Signature pad menyerahkan ready:', !padMenyerahkan.isEmpty());
                    }
                }, 50);
                
                padMenyerahkan.addEventListener('endStroke', function() {
                    if (inputMenyerahkan && !padMenyerahkan.isEmpty()) {
                        inputMenyerahkan.value = padMenyerahkan.toDataURL('image/png');
                        console.log('Signature menyerahkan captured');
                    }
                });
            }

            // Initialize signature pad for "penerima" if not already initialized
            if (canvasPenerima && !padPenerima) {
                console.log('Creating signature pad penerima...');
                
                // Force canvas dimensions
                canvasPenerima.style.width = '100%';
                canvasPenerima.style.height = '300px';
                canvasPenerima.width = 300;
                canvasPenerima.height = 300;
                
                padPenerima = new SignaturePad(canvasPenerima, {
                    backgroundColor: 'rgba(255, 255, 255, 0)',
                    penColor: 'rgb(0, 0, 0)',
                    minWidth: 0.5,
                    maxWidth: 2.5,
                    throttle: 16,
                    minDistance: 5
                });
                
                // Load existing signature if available
                if (existingSignaturePenerima) {
                    padPenerima.fromDataURL(existingSignaturePenerima);
                }
                
                // Test if canvas is working
                setTimeout(() => {
                    if (padPenerima) {
                        resizeCanvas(canvasPenerima, padPenerima);
                        if (existingSignaturePenerima) {
                            padPenerima.fromDataURL(existingSignaturePenerima);
                        }
                        console.log('Signature pad penerima ready:', !padPenerima.isEmpty());
                    }
                }, 50);
                
                padPenerima.addEventListener('endStroke', function() {
                    if (inputPenerima && !padPenerima.isEmpty()) {
                        inputPenerima.value = padPenerima.toDataURL('image/png');
                        console.log('Signature penerima captured');
                    }
                });
            }

            // Make globally accessible
            window.padMenyerahkan = padMenyerahkan;
            window.padPenerima = padPenerima;
        }

        // Make function globally accessible
        window.initializeSignaturePads = initializeSignaturePads;

        document.addEventListener('DOMContentLoaded', function () {
            // ============================================
            // SIGNATURE PAD CONFIGURATION
            // ============================================
            const berkasCheckbox = document.getElementById('berkas');
            const formUlt = document.querySelector('form[action="{{ route('ult.update', $layananULT->id) }}"]');

            // Initialize signature pads immediately if berkas is already checked
            if (berkasCheckbox && berkasCheckbox.checked) {
                setTimeout(initializeSignaturePads, 300);
            }

            // Global resize helper
            window.signaturePads = {
                resize: function() {
                    if (padMenyerahkan) {
                        const canvasMenyerahkan = document.getElementById('signature-pad-menyerahkan');
                        resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                    }
                    if (padPenerima) {
                        const canvasPenerima = document.getElementById('signature-pad-penerima');
                        resizeCanvas(canvasPenerima, padPenerima);
                    }
                }
            };

            window.addEventListener('resize', () => {
                window.signaturePads.resize();
            });

            // Clear signature buttons - improved functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.clear-signature')) {
                    const btn = e.target.closest('.clear-signature');
                    const container = btn.closest('.col-md-6');
                    const canvas = container ? container.querySelector('canvas') : null;
                    
                    if (canvas && canvas.id === 'signature-pad-menyerahkan' && padMenyerahkan) {
                        padMenyerahkan.clear();
                        const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                        if (inputMenyerahkan) inputMenyerahkan.value = '';
                        console.log('Cleared signature menyerahkan');
                    } else if (canvas && canvas.id === 'signature-pad-penerima' && padPenerima) {
                        padPenerima.clear();
                        const inputPenerima = document.getElementById('signature-penerima');
                        if (inputPenerima) inputPenerima.value = '';
                        console.log('Cleared signature penerima');
                    }
                }
            });

            // Clear signatures when berkas is unchecked
            if (berkasCheckbox) {
                berkasCheckbox.addEventListener('change', function () {
                    if (!berkasCheckbox.checked) {
                        if (padMenyerahkan) {
                            padMenyerahkan.clear();
                            const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                            if (inputMenyerahkan) inputMenyerahkan.value = '';
                        }
                        if (padPenerima) {
                            padPenerima.clear();
                            const inputPenerima = document.getElementById('signature-penerima');
                            if (inputPenerima) inputPenerima.value = '';
                        }
                    }
                });
            }

            // ============================================
            // TANDA TANGAN OTOMATIS HANDLER
            // ============================================
            const ttdTamuCheckbox = document.getElementById('ttd_tamu');
            const ttdPetugasCheckbox = document.getElementById('ttd_petugas');
            const signatureTamuContainer = document.getElementById('signature-tamu-container');
            const signaturePetugasContainer = document.getElementById('signature-petugas-container');

            // Function to toggle signature tamu visibility
            function toggleSignatureTamu() {
                if (ttdTamuCheckbox && ttdTamuCheckbox.checked) {
                    // Hide signature tamu container
                    if (signatureTamuContainer) {
                        signatureTamuContainer.style.display = 'none';
                    }
                    
                    // Clear signature pad and reset value
                    if (padMenyerahkan) {
                        padMenyerahkan.clear();
                        const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                        if (inputMenyerahkan) inputMenyerahkan.value = '';
                    }
                } else {
                    // Show signature tamu container
                    if (signatureTamuContainer) {
                        signatureTamuContainer.style.display = '';
                    }
                    
                    // Force destroy and reinitialize signature pad tamu
                    if (padMenyerahkan) {
                        padMenyerahkan.off();
                        padMenyerahkan = null;
                    }
                    window.padMenyerahkan = null;
                    
                    // Reinitialize after a short delay
                    setTimeout(() => {
                        const canvasMenyerahkan = document.getElementById('signature-pad-menyerahkan');
                        const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                        
                        if (canvasMenyerahkan) {
                            console.log('Reinitializing signature pad tamu...');
                            
                            // Force canvas dimensions
                            canvasMenyerahkan.style.width = '100%';
                            canvasMenyerahkan.style.height = '300px';
                            canvasMenyerahkan.width = 300;
                            canvasMenyerahkan.height = 300;
                            
                            padMenyerahkan = new SignaturePad(canvasMenyerahkan, {
                                backgroundColor: 'rgba(255, 255, 255, 0)',
                                penColor: 'rgb(0, 0, 0)',
                                minWidth: 0.5,
                                maxWidth: 2.5,
                                throttle: 16,
                                minDistance: 5
                            });
                            
                            setTimeout(() => {
                                if (padMenyerahkan) {
                                    resizeCanvas(canvasMenyerahkan, padMenyerahkan);
                                    console.log('Signature pad tamu ready');
                                }
                            }, 50);
                            
                            padMenyerahkan.addEventListener('endStroke', function() {
                                if (inputMenyerahkan && !padMenyerahkan.isEmpty()) {
                                    inputMenyerahkan.value = padMenyerahkan.toDataURL('image/png');
                                    console.log('Signature tamu captured');
                                }
                            });
                            
                            window.padMenyerahkan = padMenyerahkan;
                        }
                    }, 150);
                }
            }

            // Function to toggle signature petugas visibility
            function toggleSignaturePetugas() {
                if (ttdPetugasCheckbox && ttdPetugasCheckbox.checked) {
                    // Hide signature petugas container
                    if (signaturePetugasContainer) {
                        signaturePetugasContainer.style.display = 'none';
                    }
                    
                    // Clear signature pad and reset value
                    if (padPenerima) {
                        padPenerima.clear();
                        const inputPenerima = document.getElementById('signature-penerima');
                        if (inputPenerima) inputPenerima.value = '';
                    }
                } else {
                    // Show signature petugas container
                    if (signaturePetugasContainer) {
                        signaturePetugasContainer.style.display = '';
                    }
                    
                    // Force destroy and reinitialize signature pad petugas
                    if (padPenerima) {
                        padPenerima.off();
                        padPenerima = null;
                    }
                    window.padPenerima = null;
                    
                    // Reinitialize after a short delay
                    setTimeout(() => {
                        const canvasPenerima = document.getElementById('signature-pad-penerima');
                        const inputPenerima = document.getElementById('signature-penerima');
                        
                        if (canvasPenerima) {
                            console.log('Reinitializing signature pad petugas...');
                            
                            // Force canvas dimensions
                            canvasPenerima.style.width = '100%';
                            canvasPenerima.style.height = '300px';
                            canvasPenerima.width = 300;
                            canvasPenerima.height = 300;
                            
                            padPenerima = new SignaturePad(canvasPenerima, {
                                backgroundColor: 'rgba(255, 255, 255, 0)',
                                penColor: 'rgb(0, 0, 0)',
                                minWidth: 0.5,
                                maxWidth: 2.5,
                                throttle: 16,
                                minDistance: 5
                            });
                            
                            setTimeout(() => {
                                if (padPenerima) {
                                    resizeCanvas(canvasPenerima, padPenerima);
                                    console.log('Signature pad petugas ready');
                                }
                            }, 50);
                            
                            padPenerima.addEventListener('endStroke', function() {
                                if (inputPenerima && !padPenerima.isEmpty()) {
                                    inputPenerima.value = padPenerima.toDataURL('image/png');
                                    console.log('Signature petugas captured');
                                }
                            });
                            
                            window.padPenerima = padPenerima;
                        }
                    }, 150);
                }
            }

            // Initialize on page load
            if (ttdTamuCheckbox) {
                toggleSignatureTamu();
                ttdTamuCheckbox.addEventListener('change', toggleSignatureTamu);
            }

            if (ttdPetugasCheckbox) {
                toggleSignaturePetugas();
                ttdPetugasCheckbox.addEventListener('change', toggleSignaturePetugas);
            }

            // Form submit handler
            if (formUlt) {
                formUlt.addEventListener('submit', function (e) {
                    const needSign = !!(berkasCheckbox && berkasCheckbox.checked);
                    if (needSign) {
                        const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                        const inputPenerima = document.getElementById('signature-penerima');
                        
                        if (inputMenyerahkan && padMenyerahkan && !padMenyerahkan.isEmpty()) {
                            inputMenyerahkan.value = padMenyerahkan.toDataURL('image/png');
                        }
                        if (inputPenerima && padPenerima && !padPenerima.isEmpty()) {
                            inputPenerima.value = padPenerima.toDataURL('image/png');
                        }
                    } else {
                        const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                        const inputPenerima = document.getElementById('signature-penerima');
                        if (inputMenyerahkan) inputMenyerahkan.value = '';
                        if (inputPenerima) inputPenerima.value = '';
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ============================================
            // ELEMENT DECLARATIONS (MUST BE FIRST)
            // ============================================
            
            // Form elements
            const berkasCheckbox = document.getElementById('berkas');
            const berkasFields = document.getElementById('berkasFields');
            const kelengkapanRadios = document.getElementsByName('kelengkapan');
            const kekuranganBerkas = document.getElementById('kekurangan_berkas');

            // Jenis layanan elements
            const jenisLayananSelect = document.getElementById('jenislayananid');
            const konsultasiWrapper = document.querySelectorAll('.konsultasi-wrapper');
            const pengaduanWrapper = document.getElementById('pengaduan-wrapper');
            const berkasCheckboxWrapper = document.getElementById('berkas-checkbox-wrapper');

            // Status pengaduan elements
            const statusPengaduanSelect = document.getElementById('statuspengaduanid');
            const tanggalTutupDiv = document.getElementById('tanggal_tutup_div');
            const tanggalPenyelesaianInput = document.getElementById('tanggal_penyelesaian_pengaduan');
            
            // Status tindak lanjut elements
            const statusTindakLanjutSelect = document.getElementById('statustindaklanjutid');
            const fileBuktiTindakLanjutDiv = document.getElementById('file_bukti_tindaklanjut_div');
            const fileBuktiTindakLanjutCheckbox = document.getElementById('file_bukti_tindaklanjut_form');
            const buktiTindakLanjutFileDiv = document.getElementById('bukti_tindaklanjut_file_div');
            
            // File penyelesaian pengaduan elements
            const checkboxSertakanFilePenyelesaianDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
            const checkFilePenyelesaianCheckbox = document.getElementById('sertakan_file_penyelesaian');
            const filePenyelesaianDiv = document.getElementById('file_penyelesaian_div');

            // ============================================
            // CHECKBOX HANDLERS
            // ============================================

            // Berkas checkbox handler
            if (berkasCheckbox) {
                berkasCheckbox.addEventListener('change', function() {
                    if (berkasFields) {
                        if (this.checked) {
                            berkasFields.classList.remove('d-none');
                            // Initialize signature pads when section becomes visible
                            setTimeout(() => {
                                if (typeof initializeSignaturePads === 'function') {
                                    initializeSignaturePads();
                                } else if (window.initializeSignaturePads) {
                                    window.initializeSignaturePads();
                                }
                            }, 300);
                        } else {
                            berkasFields.classList.add('d-none');
                            // Clear signatures when unchecked
                            if (window.padMenyerahkan) {
                                window.padMenyerahkan.clear();
                                const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                                if (inputMenyerahkan) inputMenyerahkan.value = '';
                            }
                            if (window.padPenerima) {
                                window.padPenerima.clear();
                                const inputPenerima = document.getElementById('signature-penerima');
                                if (inputPenerima) inputPenerima.value = '';
                            }
                        }
                    }
                });
            }

            // Kelengkapan radio handler
            if (kelengkapanRadios && kelengkapanRadios.length > 0) {
                kelengkapanRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (kekuranganBerkas) {
                            if (this.value === 'Tidak Lengkap') {
                                kekuranganBerkas.classList.remove('d-none');
                            } else {
                                kekuranganBerkas.classList.add('d-none');
                            }
                        }
                    });
                });
            }

            // ============================================
            // SELECT2 EVENT HANDLERS (AFTER SELECT2 INITIALIZATION)
            // ============================================
            
            // Jenis layanan change handler - menggunakan Select2 event
            if (jenisLayananSelect) {
                // Native event untuk fallback
                jenisLayananSelect.addEventListener('change', function() {
                    handleJenisLayananChange(this.value);
                });
                
                // Select2 event (lebih reliable untuk Select2 elements)
                $(jenisLayananSelect).on('select2:select select2:clear change', function(e) {
                    const value = $(this).val();
                    handleJenisLayananChange(value);
                });
            }

            // Status pengaduan change handler - menggunakan Select2 event
            if (statusPengaduanSelect) {
                // Native event untuk fallback
                statusPengaduanSelect.addEventListener('change', function() {
                    handleStatusPengaduanChange(this.value);
                });
                
                // Select2 event (lebih reliable untuk Select2 elements)
                $(statusPengaduanSelect).on('select2:select select2:clear change', function(e) {
                    const value = $(this).val();
                    handleStatusPengaduanChange(value);
                });
            }

            // ============================================
            // HANDLER FUNCTIONS (REUSABLE)
            // ============================================
            
            function handleJenisLayananChange(value) {
                if (pengaduanWrapper) {
                    if (value === '1') {
                        pengaduanWrapper.classList.remove('d-none');
                    } else {
                        pengaduanWrapper.classList.add('d-none');
                        // Reset pengaduan fields when hidden
                        resetFields(pengaduanWrapper);
                    }
                }

                // Konsultasi (2/5/6): hanya form petugas penerima, tanpa berkas
                const isKonsultasi = JENIS_KONSULTASI.includes(String(value));
                // Pindahkan dulu agar nilainya tidak ikut ter-reset clearBerkasSection()
                movePetugasPenerima(isKonsultasi);
                if (berkasCheckboxWrapper) {
                    if (isKonsultasi) {
                        berkasCheckboxWrapper.classList.add('d-none');
                        clearBerkasSection();
                    } else {
                        berkasCheckboxWrapper.classList.remove('d-none');
                    }
                }
            }

            // Pindahkan field petugas penerima ke luar/dalam blok berkas
            function movePetugasPenerima(toOuter) {
                const field = document.getElementById('petugas-penerima-field');
                const outer = document.getElementById('petugas-penerima-outer');
                const inner = document.getElementById('petugas-penerima-inner');
                if (!field || !outer || !inner) return;

                const target = toOuter ? outer : inner;
                // Pindahkan field beserta container Select2-nya, tanpa destroy/re-init
                // agar style dan state widget tetap utuh
                if (field.parentElement !== target) {
                    target.appendChild(field);
                }
                outer.classList.toggle('d-none', !toOuter);
            }

            // Uncheck berkas dan bersihkan isian di dalamnya
            function clearBerkasSection() {
                if (berkasCheckbox) berkasCheckbox.checked = false;
                if (berkasFields) {
                    berkasFields.classList.add('d-none');
                    resetFields(berkasFields);
                }
                if (kekuranganBerkas) kekuranganBerkas.classList.add('d-none');
                if (window.padMenyerahkan) {
                    window.padMenyerahkan.clear();
                    const inputMenyerahkan = document.getElementById('signature-menyerahkan');
                    if (inputMenyerahkan) inputMenyerahkan.value = '';
                }
                if (window.padPenerima) {
                    window.padPenerima.clear();
                    const inputPenerima = document.getElementById('signature-penerima');
                    if (inputPenerima) inputPenerima.value = '';
                }
            }
            
            function handleStatusPengaduanChange(value) {
                const penyelesaianSection = document.getElementById('penyelesaian-pengaduan-section');
                const checkboxDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
                
                console.log('Status pengaduan changed to:', value); // Debug log
                
                if (value === '2') { // Status "Selesai"
                    if (penyelesaianSection) penyelesaianSection.classList.remove('d-none');
                    if (checkboxDiv) checkboxDiv.classList.remove('d-none');
                    console.log('Showing penyelesaian section'); // Debug log
                } else {
                    if (penyelesaianSection) penyelesaianSection.classList.add('d-none');
                    if (checkboxDiv) checkboxDiv.classList.add('d-none');
                    // Reset checkbox and file div
                    if (checkFilePenyelesaianCheckbox) {
                        checkFilePenyelesaianCheckbox.checked = false;
                        if (filePenyelesaianDiv) filePenyelesaianDiv.classList.add('d-none');
                    }
                    console.log('Hiding penyelesaian section'); // Debug log
                }
            }

            // File penyelesaian checkbox handler
            if (checkFilePenyelesaianCheckbox) {
                checkFilePenyelesaianCheckbox.addEventListener('change', function() {
                    if (filePenyelesaianDiv) {
                        if (this.checked) {
                            filePenyelesaianDiv.classList.remove('d-none');
                        } else {
                            filePenyelesaianDiv.classList.add('d-none');
                            resetFileInputs(filePenyelesaianDiv);
                        }
                    }
                });
            }

            // ============================================
            // UTILITY FUNCTIONS
            // ============================================
            
            function setDisabledInside(container, disabled) {
                if (!container) return;
                container.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = disabled;
                });
            }

            // Handle validation state synchronization for Select2
            function syncValidationState(selectElement) {
                const $select = $(selectElement);
                const $container = $select.next('.select2-container');
                const $selection = $container.find('.select2-selection');
                
                if ($select.hasClass('is-invalid')) {
                    $selection.addClass('is-invalid');
                } else {
                    $selection.removeClass('is-invalid');
                }
            }

            function resetFields(container) {
                if (!container) return;
                container.querySelectorAll('input, textarea, select').forEach(el => {
                    if (el.type === 'checkbox' || el.type === 'radio') {
                        el.checked = false;
                    } else if (el.multiple) {
                        // Handle multi-select elements
                        Array.from(el.options).forEach(option => option.selected = false);
                        // Trigger Select2 update if element has Select2
                        if ($(el).hasClass('select2-multiple')) {
                            $(el).val(null).trigger('change');
                            // Remove validation classes
                            $(el).removeClass('is-invalid');
                            syncValidationState(el);
                        }
                    } else {
                        el.value = '';
                        // Trigger Select2 update if element has Select2
                        if ($(el).hasClass('select2-single')) {
                            $(el).val(null).trigger('change');
                            // Remove validation classes
                            $(el).removeClass('is-invalid');
                            syncValidationState(el);
                        }
                    }
                });
            }

            function resetFileInputs(container) {
                if (!container) return;
                container.querySelectorAll('input[type="file"]').forEach(input => {
                    input.value = '';
                });
            }

            function resetSignatures() {
                // Reset signature pads if they exist
                if (window.signaturePads && typeof window.signaturePads.resize === 'function') {
                    // Clear signature inputs
                    const signatureInputs = document.querySelectorAll('input[name^="signature-"]');
                    signatureInputs.forEach(input => input.value = '');
                }
            }

            // ============================================
            // SELECT2 INITIALIZATION (MUST BE FIRST)
            // ============================================
            
            // Initialize Select2 for single selects
            $('.select2-single').select2(SELECT2_SINGLE_OPTIONS);

            // Initialize Select2 for multiple selects with consistent design
            $('.select2-multiple').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih data (dapat memilih lebih dari satu)',
                allowClear: true,
                closeOnSelect: false,
                tags: false,
                escapeMarkup: function(markup) {
                    return markup;
                },
                language: {
                    noResults: function() {
                        return "Tidak ada hasil ditemukan";
                    },
                    searching: function() {
                        return "Mencari...";
                    }
                },
                templateSelection: function(selection) {
                    return selection.text;
                },
                templateResult: function(result) {
                    if (result.loading) {
                        return result.text;
                    }
                    return result.text;
                }
            });

            // Bind validation state events
            $('.select2-single, .select2-multiple').on('select2:open select2:close change', function() {
                syncValidationState(this);
            });

            // Apply initial validation state for Select2 elements
            $('.select2-single.is-invalid, .select2-multiple.is-invalid').each(function() {
                syncValidationState(this);
            });

            // ============================================
            // MULTIPLE FILE UPLOAD HANDLERS
            // ============================================
            
            // File penyelesaian multiple upload
            const addFilePenyelesaianBtn = document.getElementById('add_file_penyelesaian');
            const multipleFilePenyelesaianWrapper = document.getElementById('multiple_file_penyelesaian_wrapper');

            if (addFilePenyelesaianBtn && multipleFilePenyelesaianWrapper) {
                addFilePenyelesaianBtn.addEventListener('click', function() {
                    const newFileGroup = document.createElement('div');
                    newFileGroup.className = 'file-penyelesaian-group mb-2 d-flex align-items-center gap-2';
                    newFileGroup.innerHTML = `
                        <input type="file" class="form-control" name="file_penyelesaian_list[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <button type="button" class="btn btn-danger btn-sm remove-file_penyelesaian"><i class="ti ti-x"></i></button>
                    `;
                    
                    multipleFilePenyelesaianWrapper.appendChild(newFileGroup);
                    updateRemoveButtonsFilePenyelesaian();
                });

                multipleFilePenyelesaianWrapper.addEventListener('click', function(e) {
                    if (e.target.closest('.remove-file_penyelesaian')) {
                        const fileGroup = e.target.closest('.file-penyelesaian-group');
                        if (fileGroup) {
                            fileGroup.remove();
                            updateRemoveButtonsFilePenyelesaian();
                        }
                    }
                });

                function updateRemoveButtonsFilePenyelesaian() {
                    const fileGroups = multipleFilePenyelesaianWrapper.querySelectorAll('.file-penyelesaian-group');
                    fileGroups.forEach((group, index) => {
                        const removeBtn = group.querySelector('.remove-file_penyelesaian');
                        if (removeBtn) {
                            // Only show remove button for forms after the first one (index > 0)
                            if (index === 0) {
                                // First form should never have remove button
                                removeBtn.classList.add('d-none');
                            } else {
                                // Forms after the first one can have remove button
                                removeBtn.classList.remove('d-none');
                            }
                        }
                    });
                }

                updateRemoveButtonsFilePenyelesaian(); // Initialize
            }
        });
    </script>
</x-app>
