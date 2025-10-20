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
        <form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data" novalidate class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            
            {{-- Platform Pengaduan Section --}}
            <div class="d-flex flex-column gap-3">
                <div class="">
                    <label for="platformid" class="form-label">Platform Pengaduan <span class="text-danger">*</span></label>
                    <select class="form-select @error('platformid') is-invalid @enderror" id="platformid" name="platformid">
                        <option value="">- Pilih Platform Pengaduan -</option>
                        @foreach ($platform_pengaduan as $platform)
                            <option value="{{ $platform->id }}" {{ old('platformid', $pengaduan->platformid) == $platform->id ? 'selected' : '' }}>
                                {{ $platform->nama_platform }}
                            </option>
                        @endforeach
                    </select>
                    @error('platformid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Dynamic Forms Based on Platform --}}
                {{-- Instagram Form --}}
                <div class="d-none " id="form_wrapper_instagram">
                    <label for="identitas_pelapor_instagram" class="form-label">
                        <i class="ti ti-brand-instagram me-1"></i>Username Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                            class="form-control @error('identitas_pelapor_instagram') is-invalid @enderror" 
                            id="identitas_pelapor_instagram" 
                            name="identitas_pelapor_instagram" 
                            placeholder="Masukkan username pelapor" 
                            value="{{ old('identitas_pelapor_instagram', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- WhatsApp Form --}}
                <div class="d-none " id="form_wrapper_whatsapp">
                    <label for="identitas_pelapor_whatsapp" class="form-label">
                        <i class="ti ti-brand-whatsapp me-1"></i>Nomor WhatsApp Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="number" 
                            class="form-control @error('identitas_pelapor_whatsapp') is-invalid @enderror" 
                            id="identitas_pelapor_whatsapp" 
                            name="identitas_pelapor_whatsapp" 
                            placeholder="Masukkan nomor WhatsApp pelapor" 
                            value="{{ old('identitas_pelapor_whatsapp', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email Form --}}
                <div class="d-none " id="form_wrapper_email">
                    <label for="identitas_pelapor_email" class="form-label">
                        <i class="ti ti-mail me-1"></i>Email Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="email" 
                            class="form-control @error('identitas_pelapor_email') is-invalid @enderror" 
                            id="identitas_pelapor_email" 
                            name="identitas_pelapor_email" 
                            placeholder="Masukkan email pelapor" 
                            value="{{ old('identitas_pelapor_email', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lapor Form --}}
                <div class="d-none " id="form_wrapper_lapor">
                    <label for="identitas_pelapor_lapor" class="form-label">
                        <i class="ti ti-user me-1"></i>Nama Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                            class="form-control @error('identitas_pelapor_lapor') is-invalid @enderror" 
                            id="identitas_pelapor_lapor" 
                            name="identitas_pelapor_lapor" 
                            placeholder="Masukkan nama pelapor" 
                            value="{{ old('identitas_pelapor_lapor', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_lapor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Platform 4 Form --}}
                <div class="d-none " id="form_wrapper_empat">
                    <label for="identitas_pelapor_empat" class="form-label">
                        <i class="ti ti-id me-1"></i>Identitas Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                            class="form-control @error('identitas_pelapor_empat') is-invalid @enderror" 
                            id="identitas_pelapor_empat" 
                            name="identitas_pelapor_empat" 
                            placeholder="Masukkan identitas pelapor" 
                            value="{{ old('identitas_pelapor_empat', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_empat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Other Platform Form --}}
                <div class="d-none " id="form_wrapper_lainnya">
                    <label for="identitas_pelapor_lainnya" class="form-label">
                        <i class="ti ti-id me-1"></i>Identitas Pelapor <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                            class="form-control @error('identitas_pelapor_lainnya') is-invalid @enderror" 
                            id="identitas_pelapor_lainnya" 
                            name="identitas_pelapor_lainnya" 
                            placeholder="Masukkan identitas pelapor" 
                            value="{{ old('identitas_pelapor_lainnya', $pengaduan->identitas_pelapor) }}">
                    @error('identitas_pelapor_lainnya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor Agenda (Only for platform 5) --}}
                <div class=" d-none" id="nomor_agenda_wrapper">
                    <label for="nomor_agenda" class="form-label">
                        <i class="ti ti-file-text me-1"></i>Nomor Agenda <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                            class="form-control @error('nomor_agenda') is-invalid @enderror" 
                            id="nomor_agenda" 
                            name="nomor_agenda" 
                            placeholder="Masukkan nomor agenda" 
                            value="{{ old('nomor_agenda', $pengaduan->nomor_agenda) }}">
                    @error('nomor_agenda')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Data Instansi Section --}}
            <div class="d-flex flex-column gap-3">
                <div class="col">
                    <div class="mb-3">
                        <label for="nama_instansi" class="form-label">
                            Asal / Nama PT / Nama Instansi <span class="text-danger">*</span>
                        </label>
                        <small class="text-muted d-block mb-2">
                            <i class="ti ti-info-circle me-1"></i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!
                        </small>
                        <input type="text" 
                               class="form-control @error('nama_instansi') is-invalid @enderror" 
                               id="nama_instansi" 
                               name="nama_instansi" 
                               placeholder="Masukkan Asal / Nama PT / Nama Instansi" 
                               value="{{ old('nama_instansi', $pengaduan->nama_instansi) }}">
                        @error('nama_instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-3">
                        <div class="col">
                            <label for="kategoritamuid" class="form-label">
                                <i class="ti ti-users me-1"></i>Kategori Pelapor <span class="text-danger">*</span>
                            </label>
                            <select name="kategoritamuid"
                                    class="form-select select2-single @error('kategoritamuid') is-invalid @enderror" 
                                    required>
                                <option value="">- Pilih Kategori Pelapor -</option>
                                @foreach ($kategori_tamu as $data)
                                    <option value="{{ $data->id }}"
                                            {{ old('kategoritamuid', $pengaduan->kategoritamuid) == $data->id ? 'selected' : '' }}>
                                        {{ $data->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategoritamuid')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col">
                            <x-select-multiple 
                                name="klasifikasi_layanan"
                                id="klasifikasi_layanan"
                                label="Klasifikasi Layanan"
                                placeholder="Pilih Klasifikasi Layanan"
                                :options="$klasifikasi_layanan->map(fn($item) => ['id' => $item->id, 'text' => $item->nama_klasifikasi])"
                                :selected="old('klasifikasi_layanan', $pengaduan->klasifikasi_layanan->pluck('id')->toArray() ?? [])"
                                :required="true"
                                :searchable="true"
                                :clearable="true"
                                theme-color="{{ $setting->theme_color }}"
                                wrapper-class=""
                            />
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="tanggal_pengaduan" class="form-label">
                            <i class="ti ti-calendar me-1"></i>Tanggal Pengaduan <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                                class="form-control @error('tanggal_pengaduan') is-invalid @enderror" 
                                id="tanggal_pengaduan" 
                                name="tanggal_pengaduan" 
                                value="{{ old('tanggal_pengaduan', optional($pengaduan->tanggal_pengaduan)->format('Y-m-d')) }}">
                        @error('tanggal_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col">
                        <x-select-multiple 
                            name="timkerjaid"
                            id="timkerjaid"
                            label="PIC Tim Kerja"
                            placeholder="Pilih PIC Tim Kerja"
                            :options="$tim_kerja->map(fn($item) => ['id' => $item->id, 'text' => $item->nama_tim])"
                            :selected="old('timkerjaid', $pengaduan->tim_kerja->pluck('id')->toArray() ?? [])"
                            :required="true"
                            :searchable="true"
                            :clearable="true"
                            theme-color="{{ $setting->theme_color }}"
                            wrapper-class=""
                        />
                    </div>
                </div>
            </div>

            {{-- Status Tindak Lanjut Section --}}
            <div class="d-flex flex-column gap-3">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="statustindaklanjutid" class="form-label">
                            <i class="ti ti-flag me-1"></i>Status Tindak Lanjut <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('statustindaklanjutid') is-invalid @enderror" 
                                id="statustindaklanjutid" 
                                name="statustindaklanjutid">
                            <option value="">Pilih Status Tindak Lanjut</option>
                            @foreach ($status_tindaklanjut as $item)
                                <option value="{{ $item->id }}" {{ old('statustindaklanjutid', $pengaduan->statustindaklanjutid) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_status_tindaklanjut }}
                                </option>
                            @endforeach
                        </select>
                        @error('statustindaklanjutid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col">
                        <label for="tanggal_tindaklanjut" class="form-label">
                            <i class="ti ti-calendar-event me-1"></i>Tanggal Tindak Lanjut <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                                class="form-control @error('tanggal_tindaklanjut') is-invalid @enderror" 
                                id="tanggal_tindaklanjut_form" 
                                name="tanggal_tindaklanjut" 
                                value="{{ old('tanggal_tindaklanjut', $pengaduan->tanggal_tindaklanjut ? $pengaduan->tanggal_tindaklanjut->format('Y-m-d') : '') }}">
                        @error('tanggal_tindaklanjut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="deskripsi_tindaklanjut" class="form-label">
                        <i class="ti ti-notes me-1"></i>Deskripsi Tindak Lanjut <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control @error('deskripsi_tindaklanjut') is-invalid @enderror" 
                                id="deskripsi_tindaklanjut" 
                                name="deskripsi_tindaklanjut" 
                                rows="4" 
                                placeholder="Masukkan deskripsi tindak lanjut yang dilakukan...">{{ old('deskripsi_tindaklanjut', $pengaduan->deskripsi_tindaklanjut) }}</textarea>
                    @error('deskripsi_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Status Pengaduan Section --}}
            <div class="d-flex flex-column gap-3">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex flex-column flex-md-row gap-3">
                        <div class="col">
                            <label for="statuspengaduanid" class="form-label">
                                <i class="ti ti-flag-3 me-1"></i>Status Pengaduan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('statuspengaduanid') is-invalid @enderror" 
                                    id="statuspengaduanid" 
                                    name="statuspengaduanid">
                                <option value="">Pilih Status Pengaduan</option>
                                @foreach ($status_pengaduan as $item)
                                    <option value="{{ $item->id }}" {{ old('statuspengaduanid', $pengaduan->statuspengaduanid) == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_status_pengaduan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('statuspengaduanid')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col d-none" id="tanggal_tutup_div">
                            <label for="tanggal_penyelesaian_pengaduan" class="form-label">
                                <i class="ti ti-calendar-check me-1"></i>Tanggal Penyelesaian Pengaduan <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('tanggal_penyelesaian_pengaduan') is-invalid @enderror" 
                                   id="tanggal_penyelesaian_pengaduan" 
                                   name="tanggal_penyelesaian_pengaduan" 
                                   value="{{ old('tanggal_penyelesaian_pengaduan', optional($pengaduan->tanggal_penyelesaian_pengaduan)->format('Y-m-d')) }}">
                            @error('tanggal_penyelesaian_pengaduan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-3">
                        {{-- Deskripsi Pengaduan (muncul jika status = 1) --}}
                        <div class="col">
                            <label for="deskripsi_pengaduan" class="form-label">
                                <i class="ti ti-file-text me-1"></i>Deskripsi Pengaduan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" 
                                    id="deskripsi" 
                                    name="deskripsi_pengaduan" 
                                    rows="4" 
                                    placeholder="Masukkan deskripsi pengaduan...">{{ old('deskripsi_pengaduan', $pengaduan->deskripsi_pengaduan) }}</textarea>
                            @error('deskripsi_pengaduan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <div class="d-none" id="checkbox_bukti_tindaklanjut_wrapper">
                            <div class="form-check mb-3">
                                <input type="checkbox" 
                                    class="form-check-input" 
                                    id="checkbox_bukti_tindaklanjut" 
                                    name="sertakan_bukti_tindaklanjut" 
                                    value="1" 
                                    {{ old('sertakan_bukti_tindaklanjut', $pengaduan->bukti_tindaklanjut && $pengaduan->bukti_tindaklanjut->count() > 0) ? 'checked' : '' }}>
                                <label for="checkbox_bukti_tindaklanjut" class="form-check-label">
                                    <i class="ti ti-file-upload me-1"></i>Sertakan Bukti Tindak Lanjut
                                </label>
                            </div>
                        </div>
                        <div class="d-none" id="bukti_tindaklanjut_upload_wrapper">
                            <div class="card border-success">
                                <div class="card-header bg-light-info">
                                    <h6 class="card-title mb-0">
                                        <i class="ti ti-file-upload me-2"></i>Upload Bukti Tindak Lanjut
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div id="multiple_bukti_tindaklanjut_file_wrapper">
                                        <div class="bukti-tindaklanjut-file-group mb-2 d-flex align-items-center gap-2">
                                            <input type="file" 
                                                class="form-control @error('bukti_tindaklanjut_file_list.0') is-invalid @enderror" 
                                                name="bukti_tindaklanjut_file_list[]" 
                                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.mp3,.mp4,.zip" >
                                            <button type="button" class="btn btn-danger btn-sm d-none remove-bukti-tindaklanjut_file">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                        @error('bukti_tindaklanjut_file_list.*')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        @if($pengaduan->bukti_tindaklanjut && $pengaduan->bukti_tindaklanjut->count())
                                            <div class="mt-2">
                                                <small class="text-muted d-block mb-1">File Tersimpan (centang untuk hapus saat simpan):</small>
                                                <ul class="mb-0 small list-unstyled" id="existing_bukti_list">
                                                    @foreach($pengaduan->bukti_tindaklanjut as $file)
                                                        <li class="mb-1 d-flex align-items-center gap-2 existing-file-item">
                                                            <label class="m-0 d-flex align-items-center gap-2">
                                                                <input type="checkbox" class="delete-bukti-checkbox" name="delete_bukti_ids[]" value="{{ $file->id }}">
                                                                <span>{{ $file->file_name }}</span>
                                                            </label>
                                                            <a class="text-decoration-underline" target="_blank" href="{{ asset('storage/dokumen-bukti-tindaklanjut/'.$file->file_name) }}">Lihat</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <small class="text-muted" id="delete_all_notice" style="display:none;">Semua file akan dihapus.</small>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-info btn-sm" id="add_bukti_tindaklanjut_file">
                                        <i class="ti ti-plus"></i> Tambah Bukti
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="ti ti-info-circle me-1"></i>Format yang didukung: jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Checkbox untuk File Penyelesaian (muncul jika status = 2) --}}
                    <div class="col">
                        <div class="d-none" id="checkbox_sertakan_file_penyelesaian_div">
                            <div class="form-check mb-3">
                                <input type="checkbox" 
                                    class="form-check-input" 
                                    id="checkbox_file_penyelesaian" 
                                    name="sertakan_file_penyelesaian" 
                                    value="1" 
                                    {{ old('sertakan_file_penyelesaian', $pengaduan->file_penyelesaian && $pengaduan->file_penyelesaian->count() > 0) ? 'checked' : '' }}>
                                <label for="checkbox_file_penyelesaian" class="form-check-label">
                                    <i class="ti ti-file-upload me-1"></i>Sertakan File Penyelesaian Pengaduan
                                </label>
                            </div>
                        </div>
                        <div class="d-none" id="file_penyelesaian_upload_wrapper">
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
                                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.mp3,.mp4,.zip">
                                            <button type="button" class="btn btn-danger btn-sm d-none remove-file_penyelesaian">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                        @error('file_penyelesaian_list.*')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        @if($pengaduan->file_penyelesaian && $pengaduan->file_penyelesaian->count())
                                            <div class="mt-2">
                                                <small class="text-muted d-block mb-1">File Tersimpan (centang untuk hapus saat simpan):</small>
                                                <ul class="mb-0 small list-unstyled" id="existing_file_penyelesaian_list">
                                                    @foreach($pengaduan->file_penyelesaian as $file)
                                                        <li class="mb-1 d-flex align-items-center gap-2 existing-file-item">
                                                            <label class="m-0 d-flex align-items-center gap-2">
                                                                <input type="checkbox" class="delete-file-penyelesaian-checkbox" name="delete_file_penyelesaian_ids[]" value="{{ $file->id }}">
                                                                <span>{{ $file->nama_file }}</span>
                                                            </label>
                                                            <a class="text-decoration-underline" target="_blank" href="{{ asset('storage/' . $file->path_file) }}">Lihat</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <small class="text-muted" id="delete_all_file_penyelesaian_notice" style="display:none;">Semua file akan dihapus.</small>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-info btn-sm" id="add_file_penyelesaian">
                                        <i class="ti ti-plus"></i> Tambah File
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="ti ti-info-circle me-1"></i>Format yang didukung: jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="row">
                <div class="col-12">
                    <div class="d-flex gap-3 justify-content-end">
                        <x-button 
                            type="submit" 
                            id="submit_button"
                            class="btn-primary" 
                            component_type="loading"
                        >
                            <i class="ti ti-check me-1"></i>
                            Simpan
                        </x-button>

                        <x-button 
                            type="button" 
                            class="btn-danger" 
                            onclick="window.location.href='{{ route('pengaduan.index') }}'"
                        >
                            <i class="ti ti-arrow-left me-1"></i>
                            Kembali
                        </x-button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const platformSelect = document.getElementById('platformid');
            const formWrapperInstagram = document.getElementById('form_wrapper_instagram');
            const formWrapperWhatsapp = document.getElementById('form_wrapper_whatsapp');
            const formWrapperEmail = document.getElementById('form_wrapper_email');
            const formWrapperLapor = document.getElementById('form_wrapper_lapor');
            const formWrapperEmpat = document.getElementById('form_wrapper_empat');
            const formWrapperLainnya = document.getElementById('form_wrapper_lainnya');
            const identitasInputs = [
                document.getElementById('identitas_pelapor_instagram'),
                document.getElementById('identitas_pelapor_whatsapp'),
                document.getElementById('identitas_pelapor_email'),
                document.getElementById('identitas_pelapor_lapor'),
                document.getElementById('identitas_pelapor_empat'),
                document.getElementById('identitas_pelapor_lainnya')
            ];
            const nomorAgendaWrapper = document.getElementById('nomor_agenda_wrapper');
            const nomorAgendaInput = document.getElementById('nomor_agenda');
            function disableAllIdentitas() { identitasInputs.forEach(i=>{ if(i){ i.disabled = true; } }); }
            function toggleFormWrapper() {
                const selectedValue = platformSelect.value;
                [formWrapperInstagram,formWrapperWhatsapp,formWrapperEmail,formWrapperLapor,formWrapperEmpat,formWrapperLainnya].forEach(w=>w.classList.add('d-none'));
                disableAllIdentitas();
                if (!selectedValue) return;
                let targetInput = null;
                if (selectedValue === '1') { formWrapperInstagram.classList.remove('d-none'); targetInput = identitasInputs[0]; }
                else if (selectedValue === '2') { formWrapperWhatsapp.classList.remove('d-none'); targetInput = identitasInputs[1]; }
                else if (selectedValue === '3') { formWrapperEmail.classList.remove('d-none'); targetInput = identitasInputs[2]; }
                else if (selectedValue === '4') { formWrapperLapor.classList.remove('d-none'); targetInput = identitasInputs[3]; }
                else if (selectedValue === '5') { formWrapperEmpat.classList.remove('d-none'); targetInput = identitasInputs[4]; }
                else { formWrapperLainnya.classList.remove('d-none'); targetInput = identitasInputs[5]; }
                if (targetInput) targetInput.disabled = false;
            }
            function toggleNomorAgenda(){
                if(platformSelect.value === '5') { nomorAgendaWrapper.classList.remove('d-none'); }
                else { nomorAgendaWrapper.classList.add('d-none'); nomorAgendaInput.value=''; }
            }
            platformSelect.addEventListener('change', ()=>{ toggleFormWrapper(); toggleNomorAgenda(); });
            toggleFormWrapper();
            toggleNomorAgenda();

            const statuspengaduanForm = document.getElementById('statuspengaduanid');
            const tanggalTutupDiv = document.getElementById('tanggal_tutup_div');
            const checkboxBuktiTindakLanjutWrapper = document.getElementById('checkbox_bukti_tindaklanjut_wrapper');
            const checkboxBuktiTindakLanjut = document.getElementById('checkbox_bukti_tindaklanjut');
            const buktiTindakLanjutUploadWrapper = document.getElementById('bukti_tindaklanjut_upload_wrapper');
            const checkboxFilePenyelesaianDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
            const checkboxFilePenyelesaian = document.getElementById('checkbox_file_penyelesaian');
            const filePenyelesaianUploadWrapper = document.getElementById('file_penyelesaian_upload_wrapper');
            const statusTindakLanjut = document.getElementById('statustindaklanjutid');
            
            function toggleStatusPengaduanFields() {
                const selectedValue = statuspengaduanForm.value;
                if (selectedValue === '2') { // Assuming '2' is the value for "Tutup"
                    tanggalTutupDiv.classList.remove('d-none');
                    checkboxFilePenyelesaianDiv.classList.remove('d-none');
                    if (checkboxFilePenyelesaian.checked) filePenyelesaianUploadWrapper.classList.remove('d-none');
                    else filePenyelesaianUploadWrapper.classList.add('d-none');
                } else {
                    tanggalTutupDiv.classList.add('d-none');
                    checkboxFilePenyelesaianDiv.classList.add('d-none');
                    filePenyelesaianUploadWrapper.classList.add('d-none');
                }
            }
            function toggleTindakLanjutFields() {
                const selectedValue = statusTindakLanjut.value;
                if (selectedValue === '1') {
                    checkboxBuktiTindakLanjutWrapper.classList.remove('d-none');
                    if (checkboxBuktiTindakLanjut.checked) buktiTindakLanjutUploadWrapper.classList.remove('d-none');
                    else buktiTindakLanjutUploadWrapper.classList.add('d-none');
                } else {
                    checkboxBuktiTindakLanjutWrapper.classList.add('d-none');
                    buktiTindakLanjutUploadWrapper.classList.add('d-none');
                }
            }
            function toggleCheckboxBuktiTindaklanjut() {
                if (checkboxBuktiTindakLanjut.checked) {
                    buktiTindakLanjutUploadWrapper.classList.remove('d-none');
                } else {
                    buktiTindakLanjutUploadWrapper.classList.add('d-none');
                }
            }
            function toggleCheckboxFilePenyelesaian() {
                if (checkboxFilePenyelesaian.checked) {
                    filePenyelesaianUploadWrapper.classList.remove('d-none');
                } else {
                    filePenyelesaianUploadWrapper.classList.add('d-none');
                }
            }
            statuspengaduanForm.addEventListener('change', toggleStatusPengaduanFields);
            toggleStatusPengaduanFields();
            statusTindakLanjut.addEventListener('change', toggleTindakLanjutFields);
            toggleTindakLanjutFields();
            if (checkboxBuktiTindakLanjut) {
                checkboxBuktiTindakLanjut.addEventListener('change', toggleCheckboxBuktiTindaklanjut);
                toggleCheckboxBuktiTindaklanjut();
            }
            if (checkboxFilePenyelesaian) {
                checkboxFilePenyelesaian.addEventListener('change', toggleCheckboxFilePenyelesaian);
                toggleCheckboxFilePenyelesaian();
            }

            function monitorDeleteAll(){
                const list = document.querySelectorAll('#existing_bukti_list .delete-bukti-checkbox');
                const notice = document.getElementById('delete_all_notice');
                if(!notice) return;
                if(!list.length){ notice.style.display='none'; return; }
                const allChecked = Array.from(list).every(cb=>cb.checked);
                notice.style.display = allChecked ? 'inline' : 'none';
            }
            function monitorDeleteAllFilePenyelesaian(){
                const list = document.querySelectorAll('#existing_file_penyelesaian_list .delete-file-penyelesaian-checkbox');
                const notice = document.getElementById('delete_all_file_penyelesaian_notice');
                if(!notice) return;
                if(!list.length){ notice.style.display='none'; return; }
                const allChecked = Array.from(list).every(cb=>cb.checked);
                notice.style.display = allChecked ? 'inline' : 'none';
            }
            
            // Setup event listeners for delete checkboxes
            document.addEventListener('change', function(e){
                if(e.target.classList && e.target.classList.contains('delete-bukti-checkbox')){ 
                    monitorDeleteAll(); 
                }
                if(e.target.classList && e.target.classList.contains('delete-file-penyelesaian-checkbox')){ 
                    monitorDeleteAllFilePenyelesaian(); 
                }
            });
            
            // Initial monitoring
            monitorDeleteAll();
            monitorDeleteAllFilePenyelesaian();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('multiple_bukti_tindaklanjut_file_wrapper');
            const addBtn = document.getElementById('add_bukti_tindaklanjut_file');

            if (addBtn) {
                addBtn.addEventListener('click', function () {
                    const group = wrapper.querySelector('.bukti-tindaklanjut-file-group');
                    if (!group) {
                        alert('Minimal satu input bukti harus ada!');
                        return;
                    }
                    const newGroup = group.cloneNode(true);
                    const input = newGroup.querySelector('input');
                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    const removeBtn = newGroup.querySelector('.remove-bukti-tindaklanjut_file');
                    if (removeBtn) removeBtn.classList.remove('d-none');
                    wrapper.appendChild(newGroup);
                });

                wrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-bukti-tindaklanjut_file') || e.target.closest('.remove-bukti-tindaklanjut_file')) {
                        const group = e.target.closest('.bukti-tindaklanjut-file-group');
                        if (group && wrapper.querySelectorAll('.bukti-tindaklanjut-file-group').length > 1) {
                            group.remove();
                        }
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filePenyelesaianWrapper = document.getElementById('multiple_file_penyelesaian_wrapper');
            const addFilePenyelesaianBtn = document.getElementById('add_file_penyelesaian');

            if (addFilePenyelesaianBtn) {
                addFilePenyelesaianBtn.addEventListener('click', function () {
                    const group = filePenyelesaianWrapper.querySelector('.file-penyelesaian-group');
                    if (!group) {
                        alert('Minimal satu input file harus ada!');
                        return;
                    }
                    const newGroup = group.cloneNode(true);
                    const input = newGroup.querySelector('input');
                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    const removeBtn = newGroup.querySelector('.remove-file_penyelesaian');
                    if (removeBtn) removeBtn.classList.remove('d-none');
                    filePenyelesaianWrapper.appendChild(newGroup);
                });

                filePenyelesaianWrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-file_penyelesaian') || 
                        e.target.closest('.remove-file_penyelesaian')) {
                        const group = e.target.closest('.file-penyelesaian-group');
                        if (group && filePenyelesaianWrapper.querySelectorAll('.file-penyelesaian-group').length > 1) {
                            group.remove();
                        }
                    }
                });
            }
        });
    </script>
</x-app>