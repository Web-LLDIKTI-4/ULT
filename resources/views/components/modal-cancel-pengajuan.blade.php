@props([
    'url_route' => '#',
    'modal_text' => null,
])

<div class="modal fade" id="{{ $attributes['id'] }}" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">
                    <i class="ti ti-xbox-x me-1"></i> Kirim Catatan Pembatalan
                </h1>
            </div>
            <form action="{{ route('pengajuan.cancel', $attributes['id_item']) }}" method="POST" class="ps-2">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Masukkan catatan pembatalan terkait pengajuan {{ $attributes['perihal'] }}!</p>
                    <div class="mb-3">
                        <label for="catatan_pembatalan" class="form-label">Catatan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('catatan_pembatalan') is-invalid @enderror" id="catatan_pembatalan" name="catatan_pembatalan" rows="3"></textarea>
                        @error('catatan_pembatalan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <x-button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">
                        <i class="ti ti-x me-1"></i>
                        Batal
                    </x-button>
                    {{-- button konfirmasi hapus --}}
                    <x-button 
                        type="submit" 
                        id="submitCatatanPembatalanButton"
                        class="btn-primary"
                        component_type="loading"
                    >
                        <i class="ti ti-send me-1"></i>
                        Kirim
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>
