<x-app>
    <x-slot:title>Pengusul</x-slot:title>
    <x-slot:breadcrumb>Ajukan Audiensi</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('pengusul.pengajuan.update', $pengajuan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                <div class="col">
                    <label for="perihal" class="form-label">Perihal</label>
                    <input type="text" class="form-control @if($errors->has('perihal')) is-invalid @endif" id="perihal" name="perihal" placeholder="Masukkan perihal pengajuan" value="{{ old('perihal', $pengajuan->perihal) }}">
                    @error('perihal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="datetime-local" name="tanggal" class="form-control @if($errors->has('tanggal')) is-invalid @endif" id="tanggal" placeholder="Masukkan tanggal" value="{{ old('tanggal', $pengajuan->tanggal) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col" id="tempatPertemuanSelectDiv">
                    <label class="form-label fw-semibold">Dilaksanakan Secara</label>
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
            <div class="mb-3 d-none" id="tempatPertemuan">
                <label class="form-label fw-semibold">Tempat Pertemuan</label>
                <input type="text" id="tempatPertemuanForm" name="tempat_pertemuan" class="form-control @error('tempat_pertemuan') is-invalid @enderror" value="{{ old('tempat_pertemuan', $pengajuan->tempat_pertemuan) }}">
                @error('tempat_pertemuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror   
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @if($errors->has('deskripsi')) is-invalid @endif" id="deskripsi" name="deskripsi" rows="5" placeholder="Deskripsi">{{ old('deskripsi', $pengajuan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-3 justify-content-end">
                <x-button
                    type="submit"
                    id="submitPengajuanButton"
                    class="btn-primary"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button
                    type="button"
                    class="btn-danger"
                    onclick="window.location.href='{{ route('pengusul.pengajuan.draft') }}'"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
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
                    tempatPertemuanForm.value = '-';
                }
            });

            // Trigger change event on page load to set initial state
            tempatPertemuanSelect.dispatchEvent(new Event('change'));
        });
    </script>
</x-app>
