@props([
    'item' => null,           // The data item (object)
    'accessName' => '',      // Permission name (e.g., 'manage-buku-register')
    'prefixRoute' => '#',     // Route prefix (e.g., 'buku-register')
    'showButton' => true,    // Control whether buttons are shown (default: true)
    'showModals' => true,    // Control whether modals are rendered (set false for responsive datatables)
    'modalDeleteTarget' => '#', // Modal target ID for delete confirmation
    'modalUpdateStatusTarget' => '#', // Modal target ID for update status confirmation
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
        $showSignatureButton = auth()->user()->roleid != 1 &&
                               $access->has_permission && 
                               $access->can_sign_pegawai && 
                               $itemId &&
                               Route::has($prefixRoute . '.updateSignPegawai');
    @endphp

    @if ($showButton && $showSignatureButton)
        <x-button 
            type="button" 
            class="btn-secondary btn-update-signature" 
            data-bs-toggle="modal"
            data-bs-target="#updateSignPegawaiModal{{ $itemId }}"
            data-bs-placement="top"
            title="Tanda Tangan Pegawai"
        >
            <i class="ti ti-signature"></i>
        </x-button>
    @endif

    {{-- Update Status Penerimaan Berkas --}}
    @php
        $canUpdateStatusUlt = $access->has_permission && 
                              $access->can_update_status_penerimaan_berkas && 
                              $item->dokumen == "YA";
        
        $canUpdateStatusNonUlt = $access->has_permission && 
                                 $access->can_update_status_penerimaan_berkas;
        
        // Hide button for roleid 1 if they have both permissions
        $isRoleIdOneWithBothPermissions = auth()->user()->roleid == 1 && 
                                          auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && 
                                          auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult');
        
        $showUpdateStatusButton = ($canUpdateStatusUlt || $canUpdateStatusNonUlt) && 
                                  $itemId && 
                                  Route::has($prefixRoute . '.updateStatus') && 
                                  $item->status_penerimaan_berkas == "Belum Diterima" &&
                                  !$isRoleIdOneWithBothPermissions;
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
            <i class="ti ti-file-check" ></i>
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
    @php
        // Check if edit button should be shown
        $canEditBase = $access->has_permission && $access->can_update && $itemId && Route::has($prefixRoute . '.edit');
        
        // Special logic for surat-ult role: hide edit button if nama_berkas is already filled
        $isSuratUlt = auth()->user()->roleid != 1 && auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult');
        $shouldHideForSuratUlt = $isSuratUlt && !empty($item->nama_berkas);
        
        // Hide edit button for roleid 1 even if they have both permissions
        $isRoleIdOne = auth()->user()->roleid == 1 && auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult');
        
        $showEditButton = $canEditBase && !$shouldHideForSuratUlt && !$isRoleIdOne;
    @endphp

    @if ($showButton && $showEditButton)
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
            data-bs-target="{{ $modalDeleteTarget }}"
        >
            <i class="ti ti-trash" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"></i>
        </x-button>
    @endif
</div>