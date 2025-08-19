<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    @if (auth()->user()->roles->id === 1)
        <x-slot:title>Layanan</x-slot:title>
    @else
        <x-slot:title>Operator</x-slot:title>
    @endif
    <x-slot:breadcrumb>Edit Pengaduan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_pelapor" class="form-label">Nama Pelapor</label>
                <input type="text" class="form-control bg-light @error('nama_pelapor') is-invalid @enderror" id="nama_pelapor" name="nama_pelapor" placeholder="Masukkan nama pelapor" value="{{ old('nama_pelapor', $pengaduan->nama_pelapor) }}">
                @error('nama_pelapor')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="kategoripelaporid" class="form-label">Kategori Pelapor</label>
                    <select class="form-select bg-light @error('kategoripelaporid') is-invalid @enderror" id="kategoripelaporid" name="kategoripelaporid">
                        <option value="">Pilih Kategori Pelapor</option>
                        @foreach ($kategori_pelapor as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategoripelaporid', $pengaduan->kategoripelaporid) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategoripelaporid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control bg-light @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $pengaduan->tanggal_masuk) }}">
                    @error('tanggal_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="klasifikasilayananid" class="form-label">Klasifikasi Layanan</label>
                    <select class="form-select bg-light @error('klasifikasilayananid') is-invalid @enderror" id="klasifikasilayananid" name="klasifikasilayananid">
                        <option value="">Pilih Klasifikasi Layanan</option>
                        @foreach ($klasifikasi_layanan as $klasifikasi)
                            <option value="{{ $klasifikasi->id }}" {{ old('klasifikasilayananid', $pengaduan->klasifikasilayananid) == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                        @endforeach
                    </select>
                    @error('klasifikasilayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="statuslayananid" class="form-label">Status</label>
                    <select class="form-select bg-light @error('statuslayananid') is-invalid @enderror" id="statuslayananid" name="statuslayananid">
                        <option value="">Pilih Status</option>
                        @foreach ($status_layanan as $status)
                            <option value="{{ $status->id }}" {{ old('statuslayananid', $pengaduan->statuslayananid) == $status->id ? 'selected' : '' }}>{{ $status->nama_status }}</option>
                        @endforeach
                    </select>
                    @error('statuslayananid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col" id="tanggal_tindak_lanjut">
                    <label for="tanggal_tindak_lanjut" class="form-label">Tanggal Tindak Lanjut</label>
                    <input type="date" class="form-control bg-light @error('tanggal_tindak_lanjut') is-invalid @enderror" id="tanggal_tindak_lanjut_form" name="tanggal_tindak_lanjut" value="{{ old('tanggal_tindak_lanjut', $pengaduan->tanggal_tindak_lanjut) }}">
                    @error('tanggal_tindak_lanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="timkerjaid" class="form-label">Tim Kerja</label>
                    <select class="form-select bg-light @error('timkerjaid') is-invalid @enderror" id="timkerjaid" name="timkerjaid">
                        <option value="">Pilih Tim Kerja</option>
                        @foreach ($tim_kerja as $tim)
                            <option value="{{ $tim->id }}" {{ old('timkerjaid', $pengaduan->timkerjaid) == $tim->id ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('timkerjaid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col" id="deskripsi_tindaklanjut">
                    <label for="deskripsi_tindaklanjut" class="form-label">Deskripsi Tindak Lanjut</label>
                    <textarea class="form-control bg-light @error('deskripsi_tindaklanjut') is-invalid @enderror" id="deskripsi_tindaklanjut_form" name="deskripsi_tindaklanjut" rows="4" placeholder="Deskripsi Tindak Lanjut">{{ old('deskripsi_tindaklanjut', $pengaduan->bukti_tindak_lanjut) }}</textarea>
                    @error('deskripsi_tindaklanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan</label>
                    <textarea class="form-control bg-light @error('deskripsi_pengaduan') is-invalid @enderror" id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="4" placeholder="Deskripsi Pengaduan">{{ old('deskripsi_pengaduan', $pengaduan->deskripsi_pengaduan) }}</textarea>
                    @error('deskripsi_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="submitPengaduanButton"
                    class="btn-custom ms-auto d-block" 
                    theme_color="{{ $setting->theme_color }}"
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-custom btn-danger" 
                    onclick="window.location.href='{{ route('pengaduan.index') }}'"
                >
                    Batal
                </x-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('statuslayananid');
            const tanggalTindakLanjutDiv = document.getElementById('tanggal_tindak_lanjut');
            const tanggalTindakLanjutInput = document.getElementById('tanggal_tindak_lanjut_form');
            const tindakLanjutDiv = document.getElementById('deskripsi_tindaklanjut');
            const tindakLanjutTextarea = document.getElementById('deskripsi_tindaklanjut_form');

            function toggleTindakLanjut() {
                const selectedOption = statusSelect.options[statusSelect.selectedIndex];
                if (selectedOption.text.trim().toLowerCase() === 'sudah tindaklanjut') {
                    tindakLanjutDiv.classList.remove('d-none');
                    tanggalTindakLanjutDiv.classList.remove('d-none');
                    tindakLanjutTextarea.value = '{{ $pengaduan->bukti_tindak_lanjut }}';
                    tanggalTindakLanjutInput.value = '{{ $pengaduan->tanggal_tindak_lanjut }}'; // Set to today's date
                } else {
                    tindakLanjutDiv.classList.add('d-none');
                    tanggalTindakLanjutDiv.classList.add('d-none');
                    tindakLanjutTextarea.value = '';
                    tanggalTindakLanjutInput.value = null;
                }
            }

            statusSelect.addEventListener('change', toggleTindakLanjut);

            // Initial state on page load
            toggleTindakLanjut();
        });
    </script>
</x-app>