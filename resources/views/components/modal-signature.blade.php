@props([
    'id' => '#',                    // Modal ID (required)
    'itemId' => '',                // Item ID for unique identification
    'title' => 'Tanda Tangan',     // Modal title
    'action' => '#',               // Form action route
    'method' => 'PUT',             // Form method (PUT/POST)
    'required' => true,            // Is signature required?
    'showBerkasInput' => false,    // Show berkas input field (for non-ULT only)
    'isULT' => false,                 // Default value for penerima berkas input
    'namaPenerimaBerkas' => [],    // Default value for nama penerima berkas input
    'berkasValue' => '',           // Default value for berkas input
    'tujuanPenerimaBerkas' => [],  // List of tujuan penerima berkas options
    'penerimaBerkasValue' => '',   // Default value for selected penerima berkas
    'signatureValue' => '',        // Existing signature data (base64)
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" data-bs-backdrop="static" aria-labelledby="{{ $id }}Label" aria-hidden="true">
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
                    
                    {{-- Input Nama Berkas untuk Penerimaan Berkas Non-ULT --}}
                    @if($showBerkasInput)
                        <div class="mb-3">
                            <label class="form-label" for="nama_berkas_{{ $itemId }}">
                                Nama Berkas 
                                @if($required)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nama_berkas') is-invalid @enderror" 
                                id="nama_berkas_{{ $itemId }}"
                                name="nama_berkas" 
                                value="{{ old('nama_berkas', $berkasValue) }}" 
                                placeholder="Masukkan nama berkas yang diterima"
                            >
                            @error('nama_berkas')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="ti ti-info-circle me-1"></i>
                                Contoh: Surat Permohonan, KTP, Surat Keterangan, dll.
                            </small>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="nama_penerima_berkas_{{ $itemId }}" class="form-label">Nama Penerima Berkas <span class="text-danger">*</span></label>
                        <select class="form-select select2-single @error('nama_penerima_berkas') is-invalid @enderror" id="nama_penerima_berkas_{{ $itemId }}" name="nama_penerima_berkas" >
                            <option value="">-- Pilih Nama Penerima Berkas --</option>
                            @if ($isULT)
                                @foreach($namaPenerimaBerkas as $item)
                                    <option value="{{ $item->nama_penerima }}" 
                                        {{ (old('nama_penerima_berkas', $penerimaBerkasValue) == $item->nama_penerima) ? 'selected' : '' }}>
                                        {{ $item->nama_penerima }}
                                    </option>
                                @endforeach
                            @else
                                @foreach($tujuanPenerimaBerkas as $item)
                                    <option value="{{ $item->tujuan_penerima }}" 
                                        {{ (old('tujuan_penerima_berkas', $penerimaBerkasValue) == $item->tujuan_penerima) ? 'selected' : '' }}>
                                        {{ $item->tujuan_penerima }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('nama_penerima_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr class="my-3">

                    <div class="border rounded p-3">
                        <label for="tanda_tangan_pegawai_{{ $itemId }}" class="form-label">
                            Tanda Tangan Pegawai YBS
                            @if($required)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <small class="text-muted d-block mb-2">
                            Tanda tangan petugas yang menerima berkas
                        </small>

                        @error('tanda_tangan_pegawai')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        
                        @if($signatureValue && $signatureValue != '')
                            {{-- Display existing signature as image --}}
                            <div class="existing-signature-display" style="border:2px solid #ddd; border-radius:8px; width:100%; background:#f8f9fa; padding:20px; text-align:center;">
                                <img src="{{ $signatureValue }}" alt="Tanda Tangan" style="max-width:100%; height:auto; max-height:250px;">
                            </div>
                            <input type="hidden" name="tanda_tangan_pegawai" value="{{ $signatureValue }}">
                            <p class="text-muted small mt-2 mb-0">
                                <i class="ti ti-info-circle me-1"></i>
                                Tanda tangan sudah tersimpan. Tutup modal jika tidak ingin mengubah.
                            </p>
                        @else
                            {{-- Signature pad for new signature --}}
                            <div class="signature-wrapper" style="border:2px solid #ddd; border-radius:8px; width:100%; background:#f8f9fa; position:relative; overflow:hidden;">
                                <canvas 
                                    id="tanda-tangan-pad-{{ $itemId }}" 
                                    class="signature-canvas"
                                    data-input-id="tanda_tangan_pegawai_{{ $itemId }}"
                                    data-signature-value="{{ old('tanda_tangan_pegawai', $signatureValue) }}"
                                    style="width:100%; height:250px; display:block; touch-action: none; cursor:crosshair;">
                                </canvas>
                                <input 
                                    type="hidden" 
                                    name="tanda_tangan_pegawai" 
                                    id="tanda_tangan_pegawai_{{ $itemId }}" 
                                    value="{{ old('tanda_tangan_pegawai', $signatureValue) }}"
                                    @if($required) required @endif
                                >
                            </div>
                            
                            <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                <i class="ti ti-refresh me-1"></i> Tanda Tangan Ulang
                            </button>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <x-button type="button" class="btn-danger px-4" data-bs-dismiss="modal">
                        <i class="ti ti-x me-1"></i>
                        Batal
                    </x-button>
                    <x-button type="submit" class="btn-primary" id="btn-save-sign{{ $itemId }}" component_type="loading"> 
                        <i class="ti ti-check me-1"></i>
                        Terima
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