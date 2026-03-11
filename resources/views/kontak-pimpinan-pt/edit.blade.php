<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('kontak-pimpinan-pt.update', $kontakPimpinanPT->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="perguruantinggiid" class="form-label">Perguruan Tinggi <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @if($errors->has('perguruantinggiid')) is-invalid @endif" id="perguruantinggiid" name="perguruantinggiid">
                        <option value="" selected>-- Pilih Perguruan Tinggi --</option>
                        @foreach($pt as $item)
                            <option value="{{ $item->id }}" {{ (old('perguruantinggiid') == $item->id) || (isset($kontakPimpinanPT) && $kontakPimpinanPT->perguruantinggiid == $item->id) ? 'selected' : '' }}>
                                {{ $item->nama_pt }}
                            </option>
                        @endforeach
                    </select>
                    @if($errors->has('perguruantinggiid'))
                        <div class="invalid-feedback">
                            {{ $errors->first('perguruantinggiid') }}
                        </div>
                    @endif
                </div>
                <div class="mb-3 col">
                    <label for="nama_pimpinan" class="form-label">Nama Pemimpin Rapat </label>
                    <input type="text" class="form-control @if($errors->has('nama_pimpinan')) is-invalid @endif" id="nama_pimpinan" name="nama_pimpinan" value="{{ old('nama_pimpinan') ?? $kontakPimpinanPT->nama_pimpinan }}">
                    @if($errors->has('nama_pimpinan'))
                        <div class="invalid-feedback">
                            {{ $errors->first('nama_pimpinan') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <label for="kontak" class="form-label">Kontak</label>
                <input type="text" class="form-control @if($errors->has('kontak')) is-invalid @endif" id="kontak" name="kontak" value="{{ old('kontak') ?? $kontakPimpinanPT->kontak }}">
                @if($errors->has('kontak'))
                    <div class="invalid-feedback">
                        {{ $errors->first('kontak') }}
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="kontak_humas_pic" class="form-label">Kontak (PIC / Humas PT)</label>
                <input type="text" class="form-control @if($errors->has('kontak_humas_pic')) is-invalid @endif" id="kontak_humas_pic" name="kontak_humas_pic" value="{{ old('kontak_humas_pic') ?? $kontakPimpinanPT->kontak_humas_pic }}">
                @if($errors->has('kontak_humas_pic'))
                    <div class="invalid-feedback">
                        {{ $errors->first('kontak_humas_pic') }}
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="sudah_di_group" class="form-label">Sudah Digroup ?</label>
                <br />
                <input type="radio" class="form-check-input @if($errors->has('sudah_di_group')) is-invalid @endif" id="sudah_di_group_belum" name="sudah_di_group" value="Belum" {{ (old('sudah_di_group') == 'Belum') || (isset($kontakPimpinanPT) && $kontakPimpinanPT->sudah_di_group == 'Belum') ? 'checked' : '' }}>
                <label class="form-check-label me-3" for="sudah_di_group_belum">Belum</label>
                <input type="radio" class="form-check-input @if($errors->has('sudah_di_group')) is-invalid @endif" id="sudah_di_group_sudah" name="sudah_di_group" value="Sudah" {{ (old('sudah_di_group') == 'Sudah') || (isset($kontakPimpinanPT) && $kontakPimpinanPT->sudah_di_group == 'Sudah') ? 'checked' : '' }}>
                <label class="form-check-label" for="sudah_di_group_sudah">Sudah</label>
                @if($errors->has('sudah_di_group'))
                    <div class="invalid-feedback">
                        {{ $errors->first('sudah_di_group') }}
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="status_update" class="form-label">Status Update</label>
                <input type="date" class="form-control @if($errors->has('status_update')) is-invalid @endif" id="status_update" name="status_update" value="{{ old('status_update') ?? $kontakPimpinanPT->status_update }}" rows="3" />
                @if($errors->has('status_update'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status_update') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('kontak-pimpinan-pt.index') }}" />
        </form>
    </div>
</x-app>