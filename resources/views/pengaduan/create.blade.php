<x-app>
    <x-slot:title>Tambah Pengaduan</x-slot:title>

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
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="mb-3 col">
                <label for="platformid" class="form-label">Platform Pengaduan <span class="text-danger">*</span></label>
                <select class="form-select @error('platformid') is-invalid @enderror" id="platformid" name="platformid">
                    <option value="">- Pilih Platform Pengaduan -</option>
                    @foreach ($platform_pengaduan as $platform)
                        <option value="{{ $platform->id }}" {{ old('platformid') == $platform->id ? 'selected' : '' }}>{{ $platform->nama_platform }}</option>
                    @endforeach
                </select>
                @error('platformid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Instagram --}}
            <div class="d-none mb-3" id="form_wrapper_instagram">
                <label for="identitas_pelapor_instagram" class="form-label">Username Pelapor <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('identitas_pelapor_instagram') is-invalid @enderror" id="identitas_pelapor_instagram" name="identitas_pelapor_instagram" placeholder="Masukkan username pelapor" value="{{ old('identitas_pelapor_instagram') }}">
                @error('identitas_pelapor_instagram')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Whatsapp --}}
            <div class="d-none mb-3" id="form_wrapper_whatsapp">
                <label for="identitas_pelapor_whatsapp" class="form-label">Nomor Whatsapp Pelapor <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('identitas_pelapor_whatsapp') is-invalid @enderror" id="identitas_pelapor_whatsapp" name="identitas_pelapor_whatsapp" placeholder="Masukkan nomor Whatsapp pelapor" value="{{ old('identitas_pelapor_whatsapp') }}">
                @error('identitas_pelapor_whatsapp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Email --}}
            <div class="d-none mb-3" id="form_wrapper_email">
                <label for="identitas_pelapor_email" class="form-label">Email Pelapor <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('identitas_pelapor_email') is-invalid @enderror" id="identitas_pelapor_email" name="identitas_pelapor_email" placeholder="Masukkan email pelapor" value="{{ old('identitas_pelapor_email') }}">
                @error('identitas_pelapor_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Lapor --}}
            <div class="d-none mb-3" id="form_wrapper_lapor">
                <label for="identitas_pelapor_lapor" class="form-label">Nama Pelapor <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('identitas_pelapor_lapor') is-invalid @enderror" id="identitas_pelapor_lapor" name="identitas_pelapor_lapor" placeholder="Masukkan nama pelapor" value="{{ old('identitas_pelapor_lapor') }}">
                @error('identitas_pelapor_lapor')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Empat --}}
            <div class="d-none mb-3" id="form_wrapper_empat">
                <label for="identitas_pelapor_empat" class="form-label">Identitas Pelapor <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('identitas_pelapor_empat') is-invalid @enderror" id="identitas_pelapor_empat" name="identitas_pelapor_empat" placeholder="Masukkan identitas pelapor" value="{{ old('identitas_pelapor_empat') }}">
                @error('identitas_pelapor_empat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Lainnya --}}
            <div class="d-none mb-3" id="form_wrapper_lainnya">
                <label for="identitas_pelapor_lainnya" class="form-label">Identitas Pelapor <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('identitas_pelapor_lainnya') is-invalid @enderror" id="identitas_pelapor_lainnya" name="identitas_pelapor_lainnya" placeholder="Masukkan identitas pelapor" value="{{ old('identitas_pelapor_lainnya') }}">
                @error('identitas_pelapor_lainnya')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3 d-none" id="nomor_agenda_wrapper">
                <label for="nomor_agenda" class="form-label">Nomor Agenda <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nomor_agenda') is-invalid @enderror" id="nomor_agenda" name="nomor_agenda" placeholder="Masukkan nomor agenda" value="{{ old('nomor_agenda') }}">
                @error('nomor_agenda')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="nama_instansi" class="form-label">Asal / Nama PT / Nama Instansi <span class="text-danger">*</span></label>
                <br />
                <small>
                    <i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!</i>
                </small>
                <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror" id="nama_instansi" name="nama_instansi" placeholder="Masukkan Asal / Nama PT / Nama Instansi" value="{{ old('nama_instansi') }}">
                @error('nama_instansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr />

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="kategoripelaporid" class="form-label">Kategori Pelapor <span class="text-danger">*</span></label>
                    <select name="kategoripelaporid"
                        class="form-select select2-single @error('kategoripelaporid') is-invalid @enderror" required>
                        <option value="">- Pilih Kategori Pelapor -</option>
                        @foreach ($kategori_pelapor as $data)
                            <option value="{{ $data->id }}"
                                {{ old('kategoripelaporid') == $data->id ? 'selected' : '' }}>
                                {{ $data->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategoripelaporid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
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
                <div class="mb-3 col">
                    <label for="timkerjaid" class="form-label">PIC Tim Kerja <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
                        <option value="">Pilih PIC Tim Kerja</option>
                        @foreach ($tim_kerja as $tim)
                            <option value="{{ $tim->id }}" {{ old('timkerjaid') == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('timkerjaid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr />

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="statuspengaduanid" class="form-label">Status Pengaduan <span class="text-danger">*</span></label>
                    <select class="form-select @error('statuspengaduanid') is-invalid @enderror" id="statuspengaduanid" name="statuspengaduanid">
                        <option value="">Pilih Status Pengaduan</option>
                        @foreach ($status_pengaduan as $item)
                            <option value="{{ $item->id }}" {{ old('statuspengaduanid') == $item->id ? 'selected' : '' }}>{{ $item->nama_status_pengaduan }}</option>
                        @endforeach
                    </select>
                    @error('statuspengaduanid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tanggal_pengaduan" class="form-label">Tanggal Pengaduan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_pengaduan') is-invalid @enderror" id="tanggal_pengaduan" name="tanggal_pengaduan" value="{{ old('tanggal_pengaduan', now()->format('Y-m-d')) }}">
                    @error('tanggal_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 d-none col" id="tanggal_tutup_div">
                    <label for="tanggal_penyelesaian_pengaduan" class="form-label">Tanggal Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_penyelesaian_pengaduan') is-invalid @enderror" id="tanggal_penyelesaian_pengaduan" name="tanggal_penyelesaian_pengaduan" value="{{ old('tanggal_penyelesaian_pengaduan') }}">
                    @error('tanggal_penyelesaian_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan') }}</textarea>
                    @error('deskripsi_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col d-none" id="deskripsi_penyelesaian_pengaduan_div">
                    <label for="deskripsi_penyelesaian_pengaduan" class="form-label">Deskripsi Penyelesaian Pengaduan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_penyelesaian_pengaduan') is-invalid @enderror" id="deskripsi_penyelesaian_pengaduan" name="deskripsi_penyelesaian_pengaduan" rows="4" placeholder="Deskripsi Penyelesaian Pengaduan">{{ old('deskripsi_penyelesaian_pengaduan') }}</textarea>
                    @error('deskripsi_penyelesaian_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr />

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="statustindaklanjutid" class="form-label">Status Tindak Lanjut <span class="text-danger">*</span></label>
                    <select class="form-select @error('statustindaklanjutid') is-invalid @enderror" id="statustindaklanjutid" name="statustindaklanjutid">
                        <option value="">Pilih Status Tindak Lanjut</option>
                        @foreach ($status_tindaklanjut as $item)
                            <option value="{{ $item->id }}" {{ old('statustindaklanjutid') == $item->id ? 'selected' : '' }}>{{ $item->nama_status_tindaklanjut }}</option>
                        @endforeach
                    </select>
                    @error('statustindaklanjutid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3 col" id="tanggal_tindaklanjut_div">
                    <label for="tanggal_tindaklanjut" class="form-label">Tanggal Tindak Lanjut <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_tindaklanjut') is-invalid @enderror" id="tanggal_tindaklanjut_form" name="tanggal_tindaklanjut" value="{{ old('tanggal_tindaklanjut') }}">
                    @error('tanggal_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column gap-3">
                <div class="mb-3 form-check d-none" id="file_bukti_tindaklanjut_div">
                    <input type="checkbox" class="form-check-input" id="file_bukti_tindaklanjut_form" name="file_bukti_tindaklanjut" value="1" {{ old('file_bukti_tindaklanjut') ? 'checked' : '' }}>
                    <label for="file_bukti_tindaklanjut_form" class="form-check-label">Sertakan File Bukti Tindak Lanjut</label>
                </div>

                <div class="mb-3 d-none" id="bukti_tindaklanjut_file_div">
                    <div id="multiple_bukti_tindaklanjut_file_wrapper">
                        <label class="form-label">Bukti Tindak Lanjut <span class="text-danger">*</span></label>
                        <div class="bukti-tindaklanjut-file-group mb-2 d-flex align-items-center gap-2">
                            {{-- Perbaikan: sesuaikan nama field dengan controller (double underscore) dan hilangkan titik sebelum [] --}}
                            <input type="file" class="form-control @error('bukti_tindaklanjut_file_list.0') is-invalid @enderror" name="bukti_tindaklanjut_file_list[]" placeholder="Masukkan file bukti tindak lanjut">
                            <button type="button" class="btn btn-danger btn-sm d-none remove-bukti-tindaklanjut_file"><i class="ti ti-x"></i></button>
                        </div>
                        {{-- Perbaikan key error --}}
                        @error('bukti_tindaklanjut_file_list.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" class="btn btn-success btn-sm mb-3" id="add_bukti_tindaklanjut_file"><i class="ti ti-plus"></i> Tambah Bukti</button>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_tindaklanjut') is-invalid @enderror" id="deskripsi_tindaklanjut" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut') }}</textarea>
                    @error('deskripsi_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="savePengaduan"
                    class="btn-primary ms-auto d-block" 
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
            const deskripsiPenyelesaianPengaduanDiv = document.getElementById('deskripsi_penyelesaian_pengaduan_div');
            const fileBuktiTindakLanjutDiv = document.getElementById('file_bukti_tindaklanjut_div');
            const fileBuktiTindakLanjutForm = document.getElementById('file_bukti_tindaklanjut_form');
            const multipleBuktiTindakLanjutWrapper = document.getElementById('bukti_tindaklanjut_file_div');
            const buktiTindakLanjutDiv = document.getElementById('bukti_tindaklanjut_div');
            const buktiTindakLanjutForm = document.getElementById('bukti_tindaklanjut_form');
            const statusTindakLanjut = document.getElementById('statustindaklanjutid');
            // const tanggalTindaklanjutDiv = document.getElementById('tanggal_tindaklanjut_div');
            const tanggalTindaklanjutForm = document.getElementById('tanggal_tindaklanjut_form');
            function toggleStatusPengaduanFields() {
                const selectedValue = statuspengaduanForm.value;
                if (selectedValue === '2') { // Assuming '2' is the value for "Tutup"
                    tanggalTutupDiv.classList.remove('d-none');
                    deskripsiPenyelesaianPengaduanDiv.classList.remove('d-none');
                } else {
                    tanggalTutupDiv.classList.add('d-none');
                    deskripsiPenyelesaianPengaduanDiv.classList.add('d-none');
                }
            }
            function toggleTindakLanjutFields() {
                const selectedValue = statusTindakLanjut.value;
                if (selectedValue === '1') {
                    // tanggal & file bukti tetap kondisional
                    fileBuktiTindakLanjutDiv.classList.remove('d-none');
                    if (fileBuktiTindakLanjutForm.checked) multipleBuktiTindakLanjutWrapper.classList.remove('d-none');
                    else multipleBuktiTindakLanjutWrapper.classList.add('d-none');
                } else {
                    fileBuktiTindakLanjutDiv.classList.add('d-none');
                    multipleBuktiTindakLanjutWrapper.classList.add('d-none');
                }
            }
            function toggleFileBuktiTindaklanjutField() {
                if (fileBuktiTindakLanjutForm.checked) {
                    multipleBuktiTindakLanjutWrapper.classList.remove('d-none');
                } else {
                    multipleBuktiTindakLanjutWrapper.classList.add('d-none');
                }
            }
            statuspengaduanForm.addEventListener('change', toggleStatusPengaduanFields);
            toggleStatusPengaduanFields();
            statusTindakLanjut.addEventListener('change', toggleTindakLanjutFields);
            toggleTindakLanjutFields();
            fileBuktiTindakLanjutForm.addEventListener('change', toggleFileBuktiTindaklanjutField);
            toggleFileBuktiTindaklanjutField();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('multiple_bukti_tindaklanjut_file_wrapper');
            const addBtn = document.getElementById('add_bukti_tindaklanjut_file');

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
                    group.remove();
                }
            });
        });
    </script>
</x-app>