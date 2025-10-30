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
    {{-- Tanda Tangan Pegawai Button --}}
    @php
        $showSignatureButton = $access->has_permission && 
                               $access->can_sign_pegawai && 
                               $itemId && 
                               $item->tanda_tangan_pegawai == null &&
                               Route::has($prefixRoute . '.updateSignPegawai');
    @endphp

    @if ($showButton && $showSignatureButton)
        <x-button 
            type="button" 
            class="btn-secondary btn-update-signature" 
            data-bs-toggle="modal"
            data-bs-target="#updateSignPegawaiModal{{ $itemId }}"
        >
            <i class="ti ti-signature" data-bs-toggle="tooltip" data-bs-placement="top" title="Tanda Tangan Pegawai"></i>
        </x-button>

        {{-- Modal Tanda Tangan --}}
        <div class="modal fade" id="updateSignPegawaiModal{{ $itemId }}" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">
                            <i class="ti ti-signature me-1"></i> Tanda Tangan Pegawai YBS
                        </h1>
                    </div>
                    <form action="{{ route($prefixRoute . '.updateSignPegawai', $itemId) }}" method="POST" class="ps-2">
                        <div class="modal-body">
                            @csrf
                            @method('PUT')
                            <div class="border rounded p-3">
                                <label for="tanda_tangan_pegawai_{{ $itemId }}" class="form-label">Tanda Tangan <span class="text-danger">*</span></label>
                                <small class="text-muted d-block mb-2">Tanda tangan petugas yang menerima berkas</small>
                                @error('tanda_tangan_pegawai')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:300px; background:#f8f9fa; position:relative; cursor:crosshair;">
                                    <canvas id="tanda-tangan-pad-{{ $itemId }}" width="300" height="300" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                                    <input type="hidden" name="tanda_tangan_pegawai" id="tanda_tangan_pegawai_{{ $itemId }}" value="{{ old('tanda_tangan_pegawai') }}">
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                    <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <x-button type="button" class="btn-danger px-4" data-bs-dismiss="modal">
                                <i class="ti ti-x me-1"></i>
                                Batal
                            </x-button>
                            <x-button id="updateSignPegawaiButton{{ $itemId }}" type="submit" class="btn-primary" component_type="loading"> 
                                <i class="ti ti-check me-1"></i>
                                Terima
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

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