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
                <div class="modal-header">
                    <h1 class="modal-title fs-5">
                        <i class="ti ti-trash me-1"></i> Konfirmasi Hapus
                    </h1>
                </div>
                <div class="modal-body">
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus data ini?
                        <br />
                        @if ($modal_text)
                            <span class="text-danger">{{ $modal_text }}</span>
                        @endif
                    </p>
                </div>
                <div class="modal-footer">
                    <form action="{{ $url_route ?? '#' }}" method="POST" class="ps-2">
                        @csrf
                        @method('DELETE')
                        <x-button type="button" class="btn-primary px-4" data-bs-dismiss="modal">
                            <i class="ti ti-x me-1"></i>
                            Batal
                        </x-button>
                        {{-- button konfirmasi hapus --}}
                        <x-button type="submit" class="btn-danger" id="confirmDeleteButton" component_type="loading"> 
                            <i class="ti ti-trash me-1"></i>
                            Ya, Hapus! 
                        </x-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif