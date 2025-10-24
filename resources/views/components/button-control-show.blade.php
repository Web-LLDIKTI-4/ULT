@props([
    'accessName' => '',       // Permission name (e.g., 'manage-buku-register
    'item' => null,           // The data item (object
    'prefixRoute' => '#',     // Route prefix (e.g., 'buku-register'
    'showBackButton' => true, // Control whether back button is shown (default: true)
])

@php
    $access = auth()->user()->getPermissionAccess($accessName);
    $itemID = $item->id ?? null;
@endphp

<div class="d-flex justify-content-end gap-3">
    @if ($access->has_permission && $access->can_update && $itemID && Route::has($prefixRoute . '.edit'))
        <x-button type="button" onclick="window.location.href='{{ route($prefixRoute . '.edit', $itemID) }}'" class="btn btn-primary">
            <i class="ti ti-pencil me-1"></i> Edit
        </x-button>
    @endif
    
    @if ($showBackButton)
        <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route($prefixRoute . '.index') }}'">
            <i class="ti ti-arrow-left me-1"></i>
            Kembali
        </x-button>
    @endif
</div>