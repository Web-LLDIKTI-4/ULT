@props([
    'backUrl' => "#",
])

<div class="d-flex justify-content-between">
    <x-button
        type="button" 
        class="btn-danger" 
        onclick="location.href='{{ $backUrl }}'"
    >
        <i class="ti ti-arrow-left me-1"></i>
        Kembali
    </x-button>
    <x-button 
        type="submit" 
        class="btn-primary" 
        id="btnSave"
        component_type="loading"
    >
        <i class="ti ti-check me-1"></i>
        Simpan
    </x-button>
</div>