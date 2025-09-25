<x-app>
    <x-slot:title>Sekretaris Dashboard</x-slot:title>
    <x-slot:breadcrumb>Detail Pengajuan</x-slot:breadcrumb>

    <x-alert />
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                <strong>Gagal!</strong>
                <ul class="mb-0 ps-3 numbered-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold" style="color:{{ $setting->theme_color }};">
                {{ $pengajuan->perihal }}
                <br />
                <small class="text-muted fw-semibold">
                    <i>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d F Y, H:i') }} WIB</i>
                </small>
            </h5>
            <span class="badge text-white border-0 rounded-pill px-3 py-2
                @if($pengajuan->status === 'pending') bg-warning text-dark
                @elseif($pengajuan->status === 'approved') bg-success
                @else bg-danger
                @endif
            ">{{ $pengajuan->status === 'pending' ? 'Menunggu Disetujui' : ($pengajuan->status === 'approved' ? 'Disetujui' : 'Ditolak') }}</span>
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Pengusul:</span> {{ $pengajuan->user->name ?? '-' }}
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Waktu dan Tempat:</span> 
            {{ $pengajuan->pelaksanaan === 'daring' ? 'Meeting Online' : $pengajuan->tempat_pertemuan }}, 
            {{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d F Y, H:i') }} WIB
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Pelaksanaan :</span> 
            {{ $pengajuan->pelaksanaan === 'daring' ? 'Meeting Online' : 'Secara Tatap Muka' }}
        </div>
        @if ($pengajuan->pelaksanaan === 'luring')
            <span class="fw-semibold">Tempat Pertemuan:</span> 
            <div class="mb-2 bg-light p-3 rounded-3">
                {!! format_text($pengajuan->tempat_pertemuan) ?? '-' !!}
            </div>
        @endif
        <span class="fw-semibold">Deskripsi:</span> 
        <div class="mb-2 bg-light p-3 rounded-3">
            {!! format_text($pengajuan->deskripsi) ?? '-' !!}
        </div>
        @if ($pengajuan->status === 'declined')
            <span class="fw-semibold">Catatan Penolakkan:</span> 
            <div class="mb-2 bg-light p-3 rounded-3">
                {!! format_text($pengajuan->catatan) ?? '-' !!}
            </div>
        @endif
        @if ($pengajuan->status === 'approved' && $pengajuan->tempat_pertemuan === 'daring')
            <hr />
            <x-button 
                type="button"
                onclick="window.location.href='{{ route('meet.index', $pengajuan->id) }}'" 
                class="btn-success text-white ms-auto d-block"
            >
                <i class="bi bi-camera-video me-2"></i>Mulai Pertemuan
            </x-button>
        @endif

        {{-- Tampilkan Form hanya ketika status pending --}}
        @if ($pengajuan->status === 'pending')
            <hr />
            <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                    <div class="mb-3 col">
                        <label class="form-label fw-semibold">Status Pengajuan <span class="text-danger">*</span></label>
                        <select name="status" class="form-select select2-single @error('status') is-invalid @enderror" id="status">
                            <option value="">- Pilih Status -</option>
                            <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="declined" {{ old('status') === 'declined' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col d-none" id="pelaksanaanDiv">
                        <label class="form-label fw-semibold">Dilaksanakan Secara <span class="text-danger">*</span></label>
                        <select name="pelaksanaan" class="form-select select2-single @error('pelaksanaan') is-invalid @enderror" id="pelaksanaan">
                            <option value="">- Pilih Pelaksanaan -</option>
                            <option value="daring" {{ old('pelaksanaan', $pengajuan->pelaksanaan) === 'daring' ? 'selected' : '' }}>Secara Daring</option>
                            <option value="luring" {{ old('pelaksanaan', $pengajuan->pelaksanaan) === 'luring' ? 'selected' : '' }}>Secara Luring</option>
                        </select>
                        @error('pelaksanaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3 d-none" id="tanggalDiv">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="tanggal" class="form-control @if($errors->has('tanggal')) is-invalid @endif" id="tanggalForm" placeholder="Masukkan tanggal" value="{{ old('tanggal', $pengajuan->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 d-none" id="linkMeeting">
                    <label class="form-label fw-semibold">Link Meeting <span class="text-danger">*</span></label>
                    <input type="text" id="linkMeetingForm" name="link_meeting" class="form-control @error('link_meeting') is-invalid @enderror" value="{{ old('link_meeting') }}">
                    @error('link_meeting')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror   
                </div>
                <div class="mb-3 d-none" id="tempatPertemuan">
                    <label class="form-label fw-semibold">Tempat Pertemuan <span class="text-danger">*</span></label>
                    <input type="text" id="tempatPertemuanForm" name="tempat_pertemuan" class="form-control @error('tempat_pertemuan') is-invalid @enderror" value="{{ old('tempat_pertemuan') }}">
                    @error('tempat_pertemuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror   
                </div>
                <div class="mb-3 d-none" id="catatan">
                    <label for="catatan" class="form-label">Catatan Penolakkan <span class="text-danger">*</span></label>
                    <textarea name="catatan" id="catatanTextarea" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <x-button 
                    type="submit" 
                    id="saveButton"
                    class="btn-primary ms-auto d-block"
                    component_type="loading"
                >
                    Kirim Perubahan
                </x-button>
            </form>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const catatanDiv = document.getElementById('catatan');
            const catatanTextarea = document.getElementById('catatanTextarea');
            const pelaksanaanDiv = document.getElementById('pelaksanaanDiv');
            const pelaksaanSelect = document.getElementById('pelaksanaan');
            const tempatPertemuanDiv = document.getElementById('tempatPertemuan');
            const tempatPertemuanForm = document.getElementById('tempatPertemuanForm');
            const tanggalDiv = document.getElementById('tanggalDiv');
            const tanggalInput = document.getElementById('tanggalForm');
            const linkMeeting = document.getElementById('linkMeeting');
            const linkMeetingForm = document.getElementById('linkMeetingForm');

            function setDisabled(div, input, show) {
                if (show) {
                    div.classList.remove('d-none');
                    input.removeAttribute('disabled');
                } else {
                    div.classList.add('d-none');
                    input.setAttribute('disabled', 'disabled');
                    if (input.tagName.toLowerCase() === 'textarea' || input.tagName.toLowerCase() === 'input') {
                        input.value = '';
                    }
                }
            }

            // Show/hide form fields based on status selection
            statusSelect.addEventListener('change', function() {
                if (statusSelect.value === 'declined') {
                    setDisabled(catatanDiv, catatanTextarea, true);
                    setDisabled(pelaksanaanDiv, pelaksaanSelect, false);
                    setDisabled(tanggalDiv, tanggalInput, false);
                    setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                    setDisabled(linkMeeting, linkMeetingForm, false);
                } else if (statusSelect.value === 'approved') {
                    setDisabled(catatanDiv, catatanTextarea, false);
                    setDisabled(pelaksanaanDiv, pelaksaanSelect, true);
                    setDisabled(tanggalDiv, tanggalInput, true);

                    if (pelaksaanSelect.value === 'luring') {
                        setDisabled(tempatPertemuanDiv, tempatPertemuanForm, true);
                        tempatPertemuanForm.value = '{{ $pengajuan->tempat_pertemuan }}';
                        setDisabled(linkMeeting, linkMeetingForm, false);
                        linkMeetingForm.value = '';
                    }else if (pelaksaanSelect.value === 'daring') {
                        setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                        tempatPertemuanForm.value = '';
                        setDisabled(linkMeeting, linkMeetingForm, true);
                        linkMeetingForm.value = '{{ $pengajuan->link_meeting }}';
                    }else {
                        setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                        tempatPertemuanForm.value = '';
                        setDisabled(linkMeeting, linkMeetingForm, false);
                        linkMeetingForm.value = '';
                    }
                } else {
                    // Jika tidak ada status yang dipilih
                    setDisabled(catatanDiv, catatanTextarea, false);
                    setDisabled(pelaksanaanDiv, pelaksaanSelect, false);
                    setDisabled(tanggalDiv, tanggalInput, false);
                    setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                    setDisabled(linkMeeting, linkMeetingForm, false);
                }
            });

            pelaksaanSelect.addEventListener('change', function() {
                if (pelaksaanSelect.value === 'luring') {
                    setDisabled(tempatPertemuanDiv, tempatPertemuanForm, true);
                    tempatPertemuanForm.value = '{{ $pengajuan->tempat_pertemuan }}';
                    setDisabled(linkMeeting, linkMeetingForm, false);
                    linkMeetingForm.value = '';
                }else if (pelaksaanSelect.value === 'daring') {
                    setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                    tempatPertemuanForm.value = '';
                    setDisabled(linkMeeting, linkMeetingForm, true);
                    linkMeetingForm.value = '{{ $pengajuan->link_meeting }}';
                }else {
                    setDisabled(tempatPertemuanDiv, tempatPertemuanForm, false);
                    tempatPertemuanForm.value = '';
                    setDisabled(linkMeeting, linkMeetingForm, false);
                    linkMeetingForm.value = '';
                }
            });

            // Trigger change event on page load to set initial state
            statusSelect.dispatchEvent(new Event('change'));
        });
    </script>
</x-app>
