@props([
    'url_route' => '#',
    'modal_text' => null,
    'accessName' => '',
])

@php
    $access = auth()->user()->getPermissionAccess($accessName);
@endphp

@if ($access->has_permission && $access->can_delete)
    <div class="modal fade" id="{{ $attributes['id'] }}" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ $url_route ?? '#' }}" method="POST" class="ps-2">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">
                            <i class="ti ti-trash me-1"></i> Konfirmasi Hapus
                        </h1>
                    </div>
                    <div class="modal-body">
                        <p class="mb-5">
                            Apakah Anda yakin ingin menghapus data ini?
                            <br />
                            @if ($modal_text)
                                <span class="text-danger">{{ $modal_text }}</span>
                            @endif
                        </p>
                        @csrf
                        @method('DELETE')
                        <div class="mb-3">
                            <label for="alasan_hapus" class="form-label">Alasan Hapus <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alasan_hapus" name="alasan_hapus" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                            <x-button type="button" class="btn-primary px-4" data-bs-dismiss="modal">
                                <i class="ti ti-x me-1"></i>
                                Batal
                            </x-button>
                            {{-- button konfirmasi hapus --}}
                            <x-button id="btn-confirm-delete" type="submit" class="btn-danger" component_type="loading"> 
                                <i class="ti ti-trash me-1"></i>
                                Ya, Hapus! 
                            </x-button>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif