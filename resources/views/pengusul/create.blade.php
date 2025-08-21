<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Pengusul Dashboard</x-slot:title>
    <x-slot:breadcrumb>Ajukan Audiensi</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('pengusul.pengajuan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
            <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                <div class="col">
                    <label for="perihal" class="form-label">Perihal</label>
                    <input type="text" class="form-control bg-light @if($errors->has('perihal')) is-invalid @endif" id="perihal" name="perihal" placeholder="Masukkan perihal pengajuan" value="{{ old('perihal') }}">
                    @error('perihal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="waktu_pertemuan_mulai" class="form-label">Mulai Tanggal</label>
                    <input type="datetime-local" name="waktu_pertemuan_mulai" class="form-control bg-light @if($errors->has('waktu_pertemuan_mulai')) is-invalid @endif" id="waktu_pertemuan_mulai" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_mulai', now()->setTimezone('Asia/Jakarta')->format('H:i')) }}">
                    @error('waktu_pertemuan_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="waktu_pertemuan_selesai" class="form-label">Sampai Tanggal</label>
                    <input type="datetime-local" name="waktu_pertemuan_selesai" class="form-control bg-light @if($errors->has('waktu_pertemuan_selesai')) is-invalid @endif" id="waktu_pertemuan_selesai" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_selesai', now()->setTimezone('Asia/Jakarta')->format('H:i')) }}">
                    @error('waktu_pertemuan_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col" id="tempatPertemuanSelectDiv">
                    <label class="form-label fw-semibold">Dilaksanakan Secara</label>
                    <select name="pelaksanaan" class="form-select bg-light @error('pelaksanaan') is-invalid @enderror" id="pelaksanaan">
                        <option value="">- Pilih Pelaksanaan -</option>
                        <option value="daring" {{ old('pelaksanaan') === 'daring' ? 'selected' : '' }}>Secara Daring</option>
                        <option value="luring" {{ old('pelaksanaan') === 'luring' ? 'selected' : '' }}>Secara Luring</option>
                    </select>
                    @error('pelaksanaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror  
                </div>
            </div>
            <div class="mb-3 d-none" id="tempatPertemuan">
                <label class="form-label fw-semibold">Tempat Pertemuan</label>
                <input type="text" id="tempatPertemuanForm" name="tempat_pertemuan" class="form-control bg-light @error('tempat_pertemuan') is-invalid @enderror" value="{{ old('tempat_pertemuan', '-') }}">
                @error('tempat_pertemuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror   
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control bg-light @if($errors->has('deskripsi')) is-invalid @endif" id="deskripsi" name="deskripsi" rows="5" placeholder="Deskripsi">{{ old('deskripsi', '-') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <x-button
                type="submit"
                id="submitPengajuanButton"
                class="btn-primary ms-auto d-block"
                component_type="loading"
            >
                Ajukan
            </x-button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tempatPertemuanSelect = document.getElementById('pelaksanaan');
            const tempatPertemuanDiv = document.getElementById('tempatPertemuan');
            const tempatPertemuanForm = document.getElementById('tempatPertemuanForm');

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
            tempatPertemuanSelect.dispatchEvent(new Event('change'));
        });
    </script>
</x-app>
