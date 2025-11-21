@props([
    'id' => '#',                // Modal ID (required)
    'title' => 'Modal Title',   // Modal title
    'backdrop' => 'static',     // Backdrop behavior ('static' or true/false)
    'isDelete' => false,        // Is this a delete confirmation modal?
    'justShow' => false,     // Just show information without form submission

    // Form
    'action' => '#',           // Form action route
    'method' => 'POST',        // Form method (POST/PUT/DELETE)

    // Button
    'confirmButtonText' => 'Ya, Lanjutkan', // Confirm button text
    'cancelButtonText' => 'Batal',   // Cancel button text
])

<div class="modal fade" id="{{ $id }}" data-bs-backdrop="{{ $backdrop }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ $action }}" method="POST" class="ps-2">
            @csrf
            @method($method)
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h1 class="modal-title fs-5 d-flex align-items-center" id="{{ $id }}Label">
                        <i class="ti ti-alert-circle text-primary me-2"></i>
                        <span class="text-uppercase">
                            @if ($isDelete)
                                Konfirmasi Hapus Data
                            @else
                                {{ $title }}
                            @endif
                        </span>
                    </h1>
                    @if ($justShow)
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    @endif
                </div>
                <div class="modal-body">
                    @if($isDelete)
                        <div>
                            <span>
                                Apakah Anda yakin ingin melanjutkan?
                            </span>
                            <div class="alert alert-info mt-3" style="font-size: 0.9rem;">
                                <i class="ti ti-alert-triangle me-1"></i>
                                Data yang telah dihapus tidak dapat dikembalikan.
                            </div>
                        </div>
                    @endif
                    {{ $slot }}
                </div>
                
                @if(!$justShow)
                    <div class="modal-footer d-flex justify-content-between">
                        <x-button type="button" class="btn-danger" data-bs-dismiss="modal">
                            <i class="ti ti-x me-1"></i>
                            {{ $cancelButtonText }}
                        </x-button>

                        {{-- button konfirmasi logout --}}
                        <x-button type="submit" class="btn-primary" component_type="loading"> 
                            <i class="ti ti-check me-1"></i>
                            {{ $confirmButtonText }}
                        </x-button>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>