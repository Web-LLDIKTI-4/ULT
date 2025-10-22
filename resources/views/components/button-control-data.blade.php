@props([
    'item' => null,           // The data item (object)
    'accessName' => '',       // Permission name (e.g., 'manage-buku-register')
    'prefixRoute' => '#',     // Route prefix (e.g., 'buku-register')
])

@php
    // Get permission access for current user's role
    $access = auth()->user()->getPermissionAccess($accessName);
    
    // Get item ID
    $itemId = $item->id ?? null;
@endphp

<div class="d-flex justify-content-center gap-2">
    {{-- Show Button --}}
    @if ($access->has_permission && $access->can_show && $itemId && Route::has($prefixRoute . '.show'))
        <x-button 
            type="button" 
            class="btn-info" 
            onclick="window.location.href='{{ route($prefixRoute . '.show', $itemId) }}'"
        >
            <i class="ti ti-eye"></i>
        </x-button>
    @endif
    
    {{-- Edit Button --}}
    @if ($access->has_permission && $access->can_update && $itemId)
        <x-button 
            type="button" 
            class="btn-primary" 
            onclick="window.location.href='{{ route($prefixRoute . '.edit', $itemId) }}'"
        >
            <i class="ti ti-pencil"></i>
        </x-button>
    @endif

    {{-- Delete Button with Modal --}}
    @if ($access->has_permission && $access->can_delete && $itemId)
        <x-button 
            type="button" 
            class="btn-danger"  
            data-bs-toggle="modal" 
            data-bs-target="#modalDataDelete{{ $itemId }}"
        >
            <i class="ti ti-trash"></i>
        </x-button>

        {{-- Delete Confirmation Modal (1 per item) --}}
        <x-modal-delete 
            id="modalDataDelete{{ $itemId }}" 
            url_route="{{ route($prefixRoute . '.destroy', $itemId) }}" 
        />
    @endif
</div>