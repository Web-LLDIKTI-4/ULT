<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Sekretaris Dashboard</x-slot:title>
    <x-slot:breadcrumb>Detail Pengajuan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h5 class="mb-0 fw-bold" style="color:{{ $setting->theme_color }};">
                {{ $pengajuan->perihal }}
                <br />
                <small class="text-muted fw-semibold">
                    <i>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d M Y H:i') }}</i>
                </small>
            </h5>
            <span class="badge
                @if($pengajuan->status === 'pending') bg-warning text-dark
                @elseif($pengajuan->status === 'approved') bg-success
                @else bg-danger
                @endif
            ">{{ ucfirst($pengajuan->status) }}</span>
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Pengusul:</span> {{ $pengajuan->user->name ?? '-' }}
        </div>
        <div class="mb-2">
            <span class="fw-semibold">Waktu dan Tempat:</span> 
            {{ $pengajuan->tempat_pertemuan ?? '-' }}, 
            {{ \Carbon\Carbon::parse($pengajuan->tanggal_pertemuan)->format('d F Y') }}, 
            {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_start)->locale('id')->isoFormat('HH:mm')}}
             - 
            {{ \Carbon\Carbon::parse($pengajuan->waktu_pertemuan_end)->locale('id')->isoFormat('HH:mm')}} WIB
        </div>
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
                        <select name="tempat_pertemuan_select" class="form-select bg-light" id="tempat_pertemuan_select">
                            <option value="">- Pilih Pelaksanaan -</option>
                            <option value="daring">Secara Daring</option>
                            <option value="luring">Secara Luring</option>
                        </select>
                    </div>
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
            const tempatPertemuanSelect = document.getElementById('tempat_pertemuan_select');
            const tempatPertemuanDiv = document.getElementById('tempatPertemuan');
            const tempatPertemuanForm = document.getElementById('tempatPertemuanForm');

            statusSelect.addEventListener('change', function() {
                if (statusSelect.value === 'declined') {
                    catatanDiv.classList.remove('d-none');
                    tempatPertemuanSelectDiv.classList.add('d-none');
                    tempatPertemuanDiv.classList.add('d-none');
                    tempatPertemuanForm.value = '-';
                } else if (statusSelect.value === 'approved') {
                    catatanDiv.classList.add('d-none');
                    tempatPertemuanSelectDiv.classList.remove('d-none');
                } else if (statusSelect.value === "") {
                    catatanDiv.classList.add('d-none');
                    tempatPertemuanSelectDiv.classList.add('d-none');
                }
            });

            tempatPertemuanSelect.addEventListener('change', function() {
                if (tempatPertemuanSelect.value === 'luring') {
                    tempatPertemuanDiv.classList.remove('d-none');
                    tempatPertemuanForm.value = '-';
                } else {
                    tempatPertemuanDiv.classList.add('d-none');
                    tempatPertemuanForm.value = 'daring';
                }
            });

            // Trigger change event on page load to set initial state
            statusSelect.dispatchEvent(new Event('change'));
        });
    </script>
</x-app>
