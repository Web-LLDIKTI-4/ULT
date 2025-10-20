<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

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
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" novalidate class="d-flex flex-column gap-3">
            @csrf
            
            {{-- Platform Pengaduan Section --}}
            <div class="d-flex flex-column gap-3">
                <div class="">
                    <label for="platformid" class="form-label">Platform Pengaduan <span class="text-danger">*</span></label>
                    <select class="form-select @error('platformid') is-invalid @enderror" id="platformid" name="platformid">
                        <option value="">- Pilih Platform Pengaduan -</option>
                        @foreach ($platform_pengaduan as $platform)
                            <option value="{{ $platform->id }}" {{ old('platformid') == $platform->id ? 'selected' : '' }}>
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
                            value="{{ old('identitas_pelapor_instagram') }}">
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
                            value="{{ old('identitas_pelapor_whatsapp') }}">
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
                            value="{{ old('identitas_pelapor_email') }}">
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
                            value="{{ old('identitas_pelapor_lapor') }}">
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
                            value="{{ old('identitas_pelapor_empat') }}">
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
                            value="{{ old('identitas_pelapor_lainnya') }}">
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
                            value="{{ old('nomor_agenda') }}">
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
                               value="{{ old('nama_instansi') }}">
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
                                            {{ old('kategoritamuid') == $data->id ? 'selected' : '' }}>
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
                                :selected="old('klasifikasi_layanan', [])"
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
                                value="{{ old('tanggal_pengaduan', now()->format('Y-m-d')) }}">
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
                            :selected="old('timkerjaid', [])"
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
                                <option value="{{ $item->id }}" {{ old('statustindaklanjutid') == $item->id ? 'selected' : '' }}>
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
                                value="{{ old('tanggal_tindaklanjut') }}">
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
                                placeholder="Masukkan deskripsi tindak lanjut yang dilakukan...">{{ old('deskripsi_tindaklanjut') }}</textarea>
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
                                    <option value="{{ $item->id }}" {{ old('statuspengaduanid') == $item->id ? 'selected' : '' }}>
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
                                   value="{{ old('tanggal_penyelesaian_pengaduan') }}">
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
                                    placeholder="Masukkan deskripsi pengaduan...">{{ old('deskripsi_pengaduan') }}</textarea>
                            @error('deskripsi_pengaduan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-3">
                    {{-- Form Upload Bukti Tindak Lanjut --}}
                    {{-- Checkbox untuk Bukti Tindak Lanjut (muncul jika status = 1) --}}
                    <div class="col">
                        <div class="d-none" id="checkbox_bukti_tindaklanjut_wrapper">
                            <div class="form-check mb-3">
                                <input type="checkbox" 
                                    class="form-check-input" 
                                    id="checkbox_bukti_tindaklanjut" 
                                    name="sertakan_bukti_tindaklanjut" 
                                    value="YA" 
                                    {{ old('sertakan_bukti_tindaklanjut') ? 'checked' : '' }}>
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
                                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.mp3,.mp4,.zip">
                                            <button type="button" class="btn btn-danger btn-sm d-none remove-bukti-tindaklanjut_file">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                        @error('bukti_tindaklanjut_file_list.*')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="button" class="btn btn-info btn-sm" id="add_bukti_tindaklanjut_file">
                                        <i class="ti ti-plus"></i> Tambah File
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="ti ti-info-circle me-1"></i>Format yang didukung: jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xlsx,zip
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Upload File Penyelesaian --}}
                    {{-- Checkbox untuk File Penyelesaian (muncul jika status = 2) --}}
                    <div class="col">
                        <div class="d-none" id="checkbox_sertakan_file_penyelesaian_div">
                            <div class="form-check mb-3">
                                <input type="checkbox" 
                                    class="form-check-input" 
                                    id="checkbox_file_penyelesaian" 
                                    name="sertakan_file_penyelesaian" 
                                    value="YA" 
                                    {{ old('sertakan_file_penyelesaian') ? 'checked' : '' }}>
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
                            id="savePengaduan"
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
    {{-- JavaScript untuk Logic Form --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ========================================
            // PLATFORM PENGADUAN LOGIC
            // ========================================
            const platformSelect = document.getElementById('platformid');
            const platformWrappers = {
                '1': document.getElementById('form_wrapper_instagram'),
                '2': document.getElementById('form_wrapper_whatsapp'),
                '3': document.getElementById('form_wrapper_email'),
                '4': document.getElementById('form_wrapper_lapor'),
                '5': document.getElementById('form_wrapper_empat'),
                'other': document.getElementById('form_wrapper_lainnya')
            };
            
            const identitasInputs = {
                '1': document.getElementById('identitas_pelapor_instagram'),
                '2': document.getElementById('identitas_pelapor_whatsapp'),
                '3': document.getElementById('identitas_pelapor_email'),
                '4': document.getElementById('identitas_pelapor_lapor'),
                '5': document.getElementById('identitas_pelapor_empat'),
                'other': document.getElementById('identitas_pelapor_lainnya')
            };
            
            const nomorAgendaWrapper = document.getElementById('nomor_agenda_wrapper');
            const nomorAgendaInput = document.getElementById('nomor_agenda');

            function resetPlatformForms() {
                // Hide all platform forms
                Object.values(platformWrappers).forEach(wrapper => {
                    if (wrapper) wrapper.classList.add('d-none');
                });
                
                // Disable all inputs
                Object.values(identitasInputs).forEach(input => {
                    if (input) input.disabled = true;
                });
                
                // Hide nomor agenda
                if (nomorAgendaWrapper) nomorAgendaWrapper.classList.add('d-none');
                if (nomorAgendaInput) nomorAgendaInput.value = '';
            }

            function handlePlatformChange() {
                const selectedValue = platformSelect.value;
                resetPlatformForms();
                
                if (!selectedValue) return;
                
                // Show appropriate form
                const targetWrapper = platformWrappers[selectedValue] || platformWrappers['other'];
                const targetInput = identitasInputs[selectedValue] || identitasInputs['other'];
                
                if (targetWrapper) targetWrapper.classList.remove('d-none');
                if (targetInput) targetInput.disabled = false;
                
                // Show nomor agenda for platform 5
                if (selectedValue === '5' && nomorAgendaWrapper) {
                    nomorAgendaWrapper.classList.remove('d-none');
                }
            }

            platformSelect.addEventListener('change', handlePlatformChange);
            handlePlatformChange(); // Initialize

            // ========================================
            // STATUS TINDAK LANJUT LOGIC
            // ========================================
            const statusTindakLanjutSelect = document.getElementById('statustindaklanjutid');
            const checkboxBuktiTindakLanjutWrapper = document.getElementById('checkbox_bukti_tindaklanjut_wrapper');
            const checkboxBuktiTindakLanjut = document.getElementById('checkbox_bukti_tindaklanjut');
            const buktiTindakLanjutUploadWrapper = document.getElementById('bukti_tindaklanjut_upload_wrapper');

            function handleStatusTindakLanjutChange() {
                const selectedValue = statusTindakLanjutSelect.value;
                
                if (selectedValue === '1') {
                    // Show checkbox for bukti tindak lanjut
                    if (checkboxBuktiTindakLanjutWrapper) {
                        checkboxBuktiTindakLanjutWrapper.classList.remove('d-none');
                    }
                    handleBuktiTindakLanjutCheckbox(); // Check current checkbox state
                } else {
                    // Hide checkbox and upload form
                    if (checkboxBuktiTindakLanjutWrapper) {
                        checkboxBuktiTindakLanjutWrapper.classList.add('d-none');
                    }
                    if (buktiTindakLanjutUploadWrapper) {
                        buktiTindakLanjutUploadWrapper.classList.add('d-none');
                    }
                    if (checkboxBuktiTindakLanjut) {
                        checkboxBuktiTindakLanjut.checked = false;
                    }
                }
            }

            function handleBuktiTindakLanjutCheckbox() {
                if (checkboxBuktiTindakLanjut && buktiTindakLanjutUploadWrapper) {
                    if (checkboxBuktiTindakLanjut.checked) {
                        buktiTindakLanjutUploadWrapper.classList.remove('d-none');
                    } else {
                        buktiTindakLanjutUploadWrapper.classList.add('d-none');
                    }
                }
            }

            if (statusTindakLanjutSelect) {
                statusTindakLanjutSelect.addEventListener('change', handleStatusTindakLanjutChange);
                handleStatusTindakLanjutChange(); // Initialize
            }

            if (checkboxBuktiTindakLanjut) {
                checkboxBuktiTindakLanjut.addEventListener('change', handleBuktiTindakLanjutCheckbox);
            }

            // ========================================
            // STATUS PENGADUAN LOGIC
            // ========================================
            const statusPengaduanSelect = document.getElementById('statuspengaduanid');
            const tanggalTutupDiv = document.getElementById('tanggal_tutup_div');
            const checkboxFilePenyelesaianDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
            const checkboxFilePenyelesaian = document.getElementById('checkbox_file_penyelesaian');
            const filePenyelesaianUploadWrapper = document.getElementById('file_penyelesaian_upload_wrapper');

            function handleStatusPengaduanChange() {
                const selectedValue = statusPengaduanSelect.value;
                
                if (selectedValue === '2') { // Status "Tutup"
                    // Show fields for closed status
                    if (tanggalTutupDiv) tanggalTutupDiv.classList.remove('d-none');
                    if (checkboxFilePenyelesaianDiv) checkboxFilePenyelesaianDiv.classList.remove('d-none');
                    
                    handleFilePenyelesaianCheckbox(); // Check current checkbox state
                } else {
                    // Hide fields for other statuses
                    if (tanggalTutupDiv) tanggalTutupDiv.classList.add('d-none');
                    if (checkboxFilePenyelesaianDiv) checkboxFilePenyelesaianDiv.classList.add('d-none');
                    if (filePenyelesaianUploadWrapper) filePenyelesaianUploadWrapper.classList.add('d-none');
                    if (checkboxFilePenyelesaian) checkboxFilePenyelesaian.checked = false;
                }
            }

            function handleFilePenyelesaianCheckbox() {
                if (checkboxFilePenyelesaian && filePenyelesaianUploadWrapper) {
                    if (checkboxFilePenyelesaian.checked) {
                        filePenyelesaianUploadWrapper.classList.remove('d-none');
                    } else {
                        filePenyelesaianUploadWrapper.classList.add('d-none');
                    }
                }
            }

            if (statusPengaduanSelect) {
                statusPengaduanSelect.addEventListener('change', handleStatusPengaduanChange);
                handleStatusPengaduanChange(); // Initialize
            }

            if (checkboxFilePenyelesaian) {
                checkboxFilePenyelesaian.addEventListener('change', handleFilePenyelesaianCheckbox);
            }

            // ========================================
            // MULTIPLE FILE UPLOAD - BUKTI TINDAK LANJUT
            // ========================================
            const buktiTindakLanjutWrapper = document.getElementById('multiple_bukti_tindaklanjut_file_wrapper');
            const addBuktiTindakLanjutBtn = document.getElementById('add_bukti_tindaklanjut_file');

            if (addBuktiTindakLanjutBtn && buktiTindakLanjutWrapper) {
                addBuktiTindakLanjutBtn.addEventListener('click', function () {
                    const originalGroup = buktiTindakLanjutWrapper.querySelector('.bukti-tindaklanjut-file-group');
                    if (!originalGroup) return;

                    const newGroup = originalGroup.cloneNode(true);
                    const input = newGroup.querySelector('input[type="file"]');
                    const removeBtn = newGroup.querySelector('.remove-bukti-tindaklanjut_file');

                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    if (removeBtn) {
                        removeBtn.classList.remove('d-none');
                    }

                    buktiTindakLanjutWrapper.appendChild(newGroup);
                });

                buktiTindakLanjutWrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-bukti-tindaklanjut_file') || 
                        e.target.closest('.remove-bukti-tindaklanjut_file')) {
                        const group = e.target.closest('.bukti-tindaklanjut-file-group');
                        const allGroups = buktiTindakLanjutWrapper.querySelectorAll('.bukti-tindaklanjut-file-group');
                        
                        // Don't remove if it's the last group
                        if (allGroups.length > 1) {
                            group.remove();
                        }
                    }
                });
            }

            // ========================================
            // MULTIPLE FILE UPLOAD - FILE PENYELESAIAN
            // ========================================
            const filePenyelesaianWrapper = document.getElementById('multiple_file_penyelesaian_wrapper');
            const addFilePenyelesaianBtn = document.getElementById('add_file_penyelesaian');

            if (addFilePenyelesaianBtn && filePenyelesaianWrapper) {
                addFilePenyelesaianBtn.addEventListener('click', function () {
                    const originalGroup = filePenyelesaianWrapper.querySelector('.file-penyelesaian-group');
                    if (!originalGroup) return;

                    const newGroup = originalGroup.cloneNode(true);
                    const input = newGroup.querySelector('input[type="file"]');
                    const removeBtn = newGroup.querySelector('.remove-file_penyelesaian');

                    if (input) {
                        input.value = '';
                        input.classList.remove('is-invalid');
                    }
                    if (removeBtn) {
                        removeBtn.classList.remove('d-none');
                    }

                    filePenyelesaianWrapper.appendChild(newGroup);
                });

                filePenyelesaianWrapper.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-file_penyelesaian') || 
                        e.target.closest('.remove-file_penyelesaian')) {
                        const group = e.target.closest('.file-penyelesaian-group');
                        const allGroups = filePenyelesaianWrapper.querySelectorAll('.file-penyelesaian-group');
                        
                        // Don't remove if it's the last group
                        if (allGroups.length > 1) {
                            group.remove();
                        }
                    }
                });
            }
        });
    </script>
</x-app>