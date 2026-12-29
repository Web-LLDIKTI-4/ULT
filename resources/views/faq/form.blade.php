<x-app>
    <x-slot:title>{{ $faq->exists ? 'Edit Data' : 'Tambah Data' }}</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ $faq->exists ? route('faq.update', $faq) : route('faq.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
            @csrf
            @if ($faq->exists)
                @method('PUT')
            @endif

            <div>
                <label for="pertanyaan" class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('pertanyaan') is-invalid @enderror" id="pertanyaan" name="pertanyaan" maxlength="255" placeholder="Masukkan pertanyaan" value="{{ old('pertanyaan', $faq->pertanyaan) }}">
                @error('pertanyaan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info mb-0">
                <i class="ti ti-info-circle me-1"></i>Jawaban bisa berupa teks, dokumen, atau keduanya. Minimal isi salah satu.
            </div>

            <div>
                <label for="jawaban" class="form-label">Jawaban</label>
                <textarea class="form-control @error('jawaban') is-invalid @enderror" id="jawaban" name="jawaban" rows="7" placeholder="Masukkan jawaban">{{ old('jawaban', $faq->jawaban) }}</textarea>
                @error('jawaban')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="file" class="form-label">Dokumen</label>
                <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp">
                <small class="text-muted d-block mt-1">Format pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png, atau webp. Maksimal 10MB. PDF dan gambar tampil di detail, jenis lain hanya bisa diunduh.</small>
                @error('file')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                @if ($faq->path_file)
                    <div class="mt-2 p-2 border rounded bg-light">
                        <small class="text-muted d-block">Dokumen saat ini:</small>
                        <a href="{{ $faq->fileUrl() }}" target="_blank" class="fw-semibold text-break">{{ $faq->nama_file }}</a>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_file" id="hapus_file" value="1" @checked(old('hapus_file'))>
                            <label class="form-check-label text-danger" for="hapus_file">Hapus dokumen ini</label>
                        </div>
                    </div>
                @endif
            </div>

            <x-button-control-form backUrl="{{ route('faq.index') }}" />
        </form>
    </div>
</x-app>
