<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Pengusul Dashboard</x-slot:title>
    <x-slot:breadcrumb>Ajukan Audiensi</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('pengusul.pengajuan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="perihal" class="form-label">Perihal</label>
                    <input type="text" class="form-control @if($errors->has('perihal')) is-invalid @endif" id="perihal" name="perihal" placeholder="Masukkan perihal pengajuan" value="{{ old('perihal') }}">
                    @error('perihal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="waktu_pertemuan_start" class="form-label">Mulai Jam</label>
                    <input type="time" name="waktu_pertemuan_start" class="form-control @if($errors->has('waktu_pertemuan_start')) is-invalid @endif" id="waktu_pertemuan_start" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_start', now()->setTimezone('Asia/Jakarta')->format('H:i')) }}">
                    @error('waktu_pertemuan_start')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="waktu_pertemuan_end" class="form-label">Sampai Jam</label>
                    <input type="time" name="waktu_pertemuan_end" class="form-control @if($errors->has('waktu_pertemuan_end')) is-invalid @endif" id="waktu_pertemuan_end" placeholder="Masukkan waktu pertemuan" value="{{ old('waktu_pertemuan_end', now()->setTimezone('Asia/Jakarta')->format('H:i')) }}">
                    @error('waktu_pertemuan_end')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="tanggal_pertemuan" class="form-label">Tanggal Rencana Pertemuan</label>
                    <input type="date" class="form-control @if($errors->has('tanggal_pertemuan')) is-invalid @endif" id="tanggal_pertemuan" name="tanggal_pertemuan" placeholder="Masukkan tanggal pertemuan" value="{{ old('tanggal_pertemuan') }}">
                    @error('tanggal_pertemuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @if($errors->has('deskripsi')) is-invalid @endif" id="deskripsi" name="deskripsi" rows="5" placeholder="Deskripsi">{{ old('deskripsi', '-') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <x-button
                type="submit"
                id="submitPengajuanButton"
                class="btn-custom ms-auto d-block"
                theme_color="{{ $setting->theme_color }}"
                component_type="loading"
            >
                Ajukan
            </x-button>
        </form>
    </div>
</x-app>
