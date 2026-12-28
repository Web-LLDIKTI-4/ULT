<x-app>
    <x-slot:title>{{ $item->exists ? 'Edit Data' : 'Tambah Data' }}</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ $item->exists ? route('standar-pelayanan.update', $item->id) : route('standar-pelayanan.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nama" class="form-label">Nama Standar Pelayanan Publik <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" maxlength="255" placeholder="Masukkan nama Standar Pelayanan Publik" value="{{ old('nama', $item->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="form-label">Deskripsi <i>(Opsional)</i></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" maxlength="5000" placeholder="Masukkan deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="file" class="form-label">Dokumen <i>(Opsional)</i></label>
                <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <small class="text-muted d-block mt-1">Format pdf, doc, docx, jpg, jpeg, atau png. Maksimal 10MB. File Word hanya bisa diunduh, tidak bisa ditampilkan di detail.</small>
                @error('file')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                @if ($item->path_file)
                    <div class="mt-2 p-2 border rounded bg-light">
                        <small class="text-muted d-block">Dokumen saat ini:</small>
                        <a href="{{ route('standar-pelayanan.unduh', $item->id) }}" class="fw-semibold text-break">{{ $item->nama_file }}</a>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_file" id="hapus_file" value="1" @checked(old('hapus_file'))>
                            <label class="form-check-label text-danger" for="hapus_file">Hapus dokumen ini</label>
                        </div>
                    </div>
                @endif
            </div>

            <x-button-control-form backUrl="{{ route('standar-pelayanan.index') }}" />
        </form>
    </div>
</x-app>
