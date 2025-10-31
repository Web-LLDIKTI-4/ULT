@props([
    'id' => '',                    // Modal ID (required)
    'itemId' => '',                // Item ID for unique identification
    'title' => 'Tanda Tangan',     // Modal title
    'label' => 'Tanda Tangan',     // Input label
    'description' => 'Silakan tanda tangan pada area di bawah ini', // Description text
    'action' => '#',               // Form action route
    'method' => 'PUT',             // Form method (PUT/POST)
    'inputName' => 'tanda_tangan_pegawai', // Input name
    'canvasHeight' => '250px',     // Canvas height
    'submitText' => 'Simpan',      // Submit button text
    'cancelText' => 'Batal',       // Cancel button text
    'clearText' => 'Tanda Tangan Ulang', // Clear button text
    'required' => true,            // Is signature required?
    'backdrop' => 'static',        // Modal backdrop (static/true/false)
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" data-bs-backdrop="{{ $backdrop }}" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="{{ $id }}Label">
                    <i class="ti ti-signature me-1"></i> {{ $title }}
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ $action }}" method="POST">
                <div class="modal-body">
                    @csrf
                    @method($method)
                    
                    {{-- Additional Hidden Fields Slot --}}
                    {{ $slot ?? '' }}
                    
                    <div class="border rounded p-3">
                        <label for="{{ $inputName }}_{{ $itemId }}" class="form-label">
                            {{ $label }} 
                            @if($required)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <small class="text-muted d-block mb-2">{{ $description }}</small>
                        
                        @error($inputName)
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        
                        <div class="signature-wrapper" style="border:2px solid #ddd; border-radius:8px; width:100%; background:#f8f9fa; position:relative; overflow:hidden;">
                            <canvas 
                                id="tanda-tangan-pad-{{ $itemId }}" 
                                class="signature-canvas"
                                data-input-id="{{ $inputName }}_{{ $itemId }}"
                                style="width:100%; height:{{ $canvasHeight }}; display:block; touch-action: none; cursor:crosshair;">
                            </canvas>
                            <input 
                                type="hidden" 
                                name="{{ $inputName }}" 
                                id="{{ $inputName }}_{{ $itemId }}" 
                                value="{{ old($inputName) }}"
                                @if($required) required @endif
                            >
                        </div>
                        
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                            <i class="ti ti-refresh me-1"></i>{{ $clearText }}
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <x-button type="button" class="btn-danger px-4" data-bs-dismiss="modal">
                        <i class="ti ti-x me-1"></i>
                        {{ $cancelText }}
                    </x-button>
                    <x-button type="submit" class="btn-primary" component_type="loading"> 
                        <i class="ti ti-check me-1"></i>
                        {{ $submitText }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Fix aria-hidden focus issue --}}
@once
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle all modals with signature
    document.querySelectorAll('.modal[id*="SignPegawai"]').forEach(modal => {
        modal.addEventListener('hide.bs.modal', function(e) {
            // Remove focus from any button before modal hides
            const activeElement = document.activeElement;
            if (activeElement && activeElement.tagName === 'BUTTON') {
                activeElement.blur();
            }
        });
    });
});
</script>
@endonce