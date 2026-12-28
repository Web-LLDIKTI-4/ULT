{{-- Asal tamu: internal PT (pilih perguruan tinggi) atau eksternal (teks bebas) --}}
@php
    // Data lama belum punya jenis_asal, anggap eksternal
    $jenisAsal = old('jenis_asal', isset($layananULT) ? ($layananULT->jenis_asal ?? 'eksternal') : null);
    $kodePt = old('kode_pt', $layananULT->kode_pt ?? null);
@endphp
<fieldset>
    <legend class="form-label float-none mb-1" style="font-size: 14px;">Asal Tamu <span class="text-danger">*</span></legend>
    <div class="d-flex flex-column flex-lg-row column-gap-4">
        <div class="form-check">
            <input class="form-check-input @error('jenis_asal') is-invalid @enderror" type="radio" name="jenis_asal" id="jenis_asal_internal" value="internal" @checked($jenisAsal === 'internal')>
            <label class="form-check-label" for="jenis_asal_internal">Internal PT (dosen, mahasiswa, dll.)</label>
        </div>
        <div class="form-check">
            <input class="form-check-input @error('jenis_asal') is-invalid @enderror" type="radio" name="jenis_asal" id="jenis_asal_eksternal" value="eksternal" @checked($jenisAsal === 'eksternal')>
            <label class="form-check-label" for="jenis_asal_eksternal">Eksternal</label>
        </div>
    </div>
    @error('jenis_asal')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</fieldset>

<div data-asal="internal" class="mt-2 {{ $jenisAsal === 'internal' ? '' : 'd-none' }}">
    <select class="form-select select2-single @error('kode_pt') is-invalid @enderror" id="kode_pt" name="kode_pt" aria-label="Perguruan Tinggi">
        <option value="">Pilih Perguruan Tinggi</option>
        @foreach ($perguruan_tinggi as $pt)
            <option value="{{ $pt->kode_pt }}" @selected((string) $kodePt === $pt->kode_pt)>{{ $pt->kode_pt }} - {{ $pt->nama_pt }}</option>
        @endforeach
    </select>
    @if ($perguruan_tinggi->isEmpty())
        <small class="text-warning d-block mt-1">
            <i class="ti ti-alert-triangle me-1"></i>Data perguruan tinggi masih kosong. Sinkronkan dulu di menu Perguruan Tinggi.
        </small>
    @endif
    @error('kode_pt')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div data-asal="eksternal" class="mt-2 {{ $jenisAsal === 'eksternal' ? '' : 'd-none' }}">
    <input type="text" class="form-control @error('asal') is-invalid @enderror" id="asal" name="asal" maxlength="255" placeholder="Masukkan asal" aria-label="Asal Tamu" value="{{ old('asal', $layananULT->asal ?? '') }}">
    <small class="text-muted d-block mb-1">
        <i class="ti ti-info-circle me-1"></i>Jika harus sama dengan PDDIKTI tidak boleh disingkat!
    </small>
    @error('asal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@push('scripts')
<script>
    document.querySelectorAll('input[name="jenis_asal"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('[data-asal]').forEach(function (el) {
                el.classList.toggle('d-none', el.dataset.asal !== radio.value);
            });
        });
    });
</script>
@endpush
