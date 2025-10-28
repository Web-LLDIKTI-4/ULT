@props([
    'item' => null,           // The data item (object)
    'accessName' => '',      // Permission name (e.g., 'manage-buku-register')
    'prefixRoute' => '#',     // Route prefix (e.g., 'buku-register')
    'showButton' => true,    // Control whether buttons are shown (default: true)
])

@php
    // Get permission access for current user's role
    $access = auth()->user()->getPermissionAccess($accessName);    
    // Get item ID
    $itemId = $item->id ?? null;
@endphp

<div class="d-flex justify-content-center gap-2">
    {{-- Update Status Penerimaan Berkas --}}
    @php
        $canUpdateStatusUlt = $access->has_permission && 
                              $access->can_update_status_penerimaan_berkas && 
                              $item->dokumen == "YA";
        
        $canUpdateStatusNonUlt = $access->has_permission && 
                                 $access->can_update_status_penerimaan_berkas;
        
        $showUpdateStatusButton = ($canUpdateStatusUlt || $canUpdateStatusNonUlt) && 
                                  $itemId && 
                                  Route::has($prefixRoute . '.updateStatus') && 
                                  $item->status_penerimaan_berkas == "Belum Diterima";
    @endphp

    @if ($showButton && $showUpdateStatusButton)
        <x-button 
            type="button" 
            class="btn-success btn-update-status" 
            data-id="{{ $itemId }}"
            data-route="{{ route($prefixRoute . '.updateStatus', $itemId) }}"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Ubah Status Penerimaan Berkas"
        >
            <i class="ti ti-file-check"></i>
        </x-button>
    @endif

    {{-- Show Button --}}
    @if ($showButton && $access->has_permission && $access->can_show && $itemId && Route::has($prefixRoute . '.show'))
        <x-button 
            type="button" 
            class="btn-info" 
            onclick="window.location.href='{{ route($prefixRoute . '.show', $itemId) }}'"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Lihat Detail"
        >
            <i class="ti ti-eye"></i>
        </x-button>
    @endif
    
    {{-- Edit Button --}}
    @if ($showButton && $access->has_permission && $access->can_update && $itemId && Route::has($prefixRoute . '.edit'))
        <x-button 
            type="button" 
            class="btn-primary" 
            onclick="window.location.href='{{ route($prefixRoute . '.edit', $itemId) }}'"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Ubah Data"
        >
            <i class="ti ti-pencil"></i>
        </x-button>
    @endif

    {{-- Delete Button with Modal --}}
    @if ($showButton && $access->has_permission && $access->can_delete && $itemId && Route::has($prefixRoute . '.destroy'))
        <x-button 
            type="button" 
            class="btn-danger"  
            data-bs-toggle="modal" 
            data-bs-target="#modalDataDelete{{ $itemId }}"
        >
            <i class="ti ti-trash" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"></i>
        </x-button>

        {{-- Delete Confirmation Modal (1 per item) --}}
        <x-modal-delete 
            id="modalDataDelete{{ $itemId }}" 
            url_route="{{ route($prefixRoute . '.destroy', $itemId) }}" 
        />
    @endif
</div>