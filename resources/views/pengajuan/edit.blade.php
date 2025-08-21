<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h5 class="mb-0 fw-bold" style="color:{{ $setting->theme_color }};">
                {{ $pengajuan->perihal }}
                <br />
                <small class="text-muted fw-semibold">
                    <i>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d M Y H:i') }}</i>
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
            {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_mulai)->format('d F Y') }}, 
            {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_mulai)->locale('id')->isoFormat('HH:mm')}}
             - 
            {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_selesai)->locale('id')->isoFormat('HH:mm')}} WIB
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
                class="btn-custom bg-success text-white ms-auto d-block"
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
                        <label class="form-label fw-semibold">Status Pengajuan</label>
                        <select name="status" class="form-select bg-light @error('status') is-invalid @enderror" id="status">
                            <option value="">- Pilih Status -</option>
                            <option value="approved">Disetujui</option>
                            <option value="declined">Ditolak</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col d-none" id="tempatPertemuanSelectDiv">
                        <label class="form-label fw-semibold">Dilaksanakan Secara</label>
                        <select name="pelaksanaan" class="form-select bg-light" id="pelaksanaan">
                            <option value="">- Pilih Pelaksanaan -</option>
                            <option value="daring" {{ old('pelaksanaan', $pengajuan->pelaksanaan) === 'daring' ? 'selected' : '' }}>Secara Daring</option>
                            <option value="luring" {{ old('pelaksanaan', $pengajuan->pelaksanaan) === 'luring' ? 'selected' : '' }}>Secara Luring</option>
                        </select>
                        @error('pelaksanaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                    <div class="col d-none" id="waktumulai">
                        <label for="waktu_pertemuan_mulai" class="form-label">Mulai Tanggal</label>
                        <input type="datetime-local" name="waktu_pertemuan_mulai" class="form-control bg-light @if($errors->has('waktu_pertemuan_mulai')) is-invalid @endif" id="waktu_pertemuan_mulai" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_mulai', $pengajuan->waktu_pertemuan_mulai) }}">
                        @error('waktu_pertemuan_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col d-none" id="waktuselesai">
                        <label for="waktu_pertemuan_selesai" class="form-label">Sampai Tanggal</label>
                        <input type="datetime-local" name="waktu_pertemuan_selesai" class="form-control bg-light @if($errors->has('waktu_pertemuan_selesai')) is-invalid @endif" id="waktu_pertemuan_selesai" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_selesai', $pengajuan->waktu_pertemuan_selesai) }}">
                        @error('waktu_pertemuan_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3 d-none" id="linkMeeting">
                    <label class="form-label fw-semibold">Link Meeting</label>
                    <input type="text" id="linkMeetingForm" name="link_meeting" class="form-control bg-light @error('link_meeting') is-invalid @enderror" value="{{ old('link_meeting', $pengajuan->link_meeting) }}">
                    @error('link_meeting')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror   
                </div>
                <div class="mb-3 d-none" id="tempatPertemuan">
                    <label class="form-label fw-semibold">Tempat Pertemuan</label>
                    <input type="text" id="tempatPertemuanForm" name="tempat_pertemuan" class="form-control bg-light @error('tempat_pertemuan') is-invalid @enderror" value="{{ old('tempat_pertemuan', '-') }}">
                    @error('tempat_pertemuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror   
                </div>
                <div class="mb-3 d-none" id="catatan">
                    <label for="catatan" class="form-label">Catatan Penolakkan</label>
                    <textarea name="catatan" id="catatan" class="form-control bg-light" rows="3">{{ old('catatan', '-') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-3">
                    <x-button 
                        type="submit" 
                        id="saveButton"
                        class="btn-custom" 
                        theme_color="{{ $setting->theme_color }}"
                        component_type="loading"
                    >
                        Kirim Perubahan
                    </x-button>
                </div>
            </form>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const catatanDiv = document.getElementById('catatan');
            const tempatPertemuanSelectDiv = document.getElementById('tempatPertemuanSelectDiv');
            const tempatPertemuanSelect = document.getElementById('pelaksanaan');
            const tempatPertemuanDiv = document.getElementById('tempatPertemuan');
            const tempatPertemuanForm = document.getElementById('tempatPertemuanForm');
            const waktuMulai = document.getElementById('waktumulai');
            const waktuSelesai = document.getElementById('waktuselesai');
            const linkMeeting = document.getElementById('linkMeeting');

            statusSelect.addEventListener('change', function() {
                if (statusSelect.value === 'declined') {
                    catatanDiv.classList.remove('d-none');
                    tempatPertemuanSelectDiv.classList.add('d-none');
                    tempatPertemuanDiv.classList.add('d-none');
                    tempatPertemuanForm.value = '-';
                    waktuMulai.classList.add('d-none');
                    waktuSelesai.classList.add('d-none');
                } else if (statusSelect.value === 'approved') {
                    catatanDiv.classList.add('d-none');
                    waktuMulai.classList.remove('d-none');
                    waktuSelesai.classList.remove('d-none');
                    tempatPertemuanSelectDiv.classList.remove('d-none');
                } else if (statusSelect.value === "") {
                    catatanDiv.classList.add('d-none');
                    waktuMulai.classList.add('d-none');
                    waktuSelesai.classList.add('d-none');
                    tempatPertemuanSelectDiv.classList.add('d-none');
                }
                
                if (statusSelect.value === 'approved' && tempatPertemuanSelect.value === 'luring') {
                    tempatPertemuanDiv.classList.remove('d-none');
                    tempatPertemuanForm.value = '{{ $pengajuan->tempat_pertemuan }}';
                    linkMeeting.classList.add('d-none');
                    linkMeeting.value = '';
                }

                if (statusSelect.value === 'approved' && tempatPertemuanSelect.value === 'daring') {
                    tempatPertemuanDiv.classList.add('d-none');
                    tempatPertemuanForm.value = '-';
                    linkMeeting.classList.remove('d-none');
                    linkMeeting.value = '';
                }
            });


            tempatPertemuanSelect.addEventListener('change', function() {
                if (tempatPertemuanSelect.value === 'luring') {
                    tempatPertemuanDiv.classList.remove('d-none');
                    tempatPertemuanForm.value = '{{ $pengajuan->tempat_pertemuan }}';
                    linkMeeting.classList.add('d-none');
                } else {
                    tempatPertemuanDiv.classList.add('d-none');
                    tempatPertemuanForm.value = '-';
                    linkMeeting.value = '';
                    linkMeeting.classList.remove('d-none');
                }
            });

            // Trigger change event on page load to set initial state
            statusSelect.dispatchEvent(new Event('change'));
        });
    </script>
</x-app>
