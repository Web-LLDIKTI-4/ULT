@props([
    'is_import' => false,
    'is_export' => false,
    'create_route' => 'dashboard.index',
    'import_route' => 'dashboard.index',
    'title' => 'Data',
    'accept' => '.xlsx,.zip',
    'label' => 'Pilih file Excel/ZIP',
    'template' => '',
    'template_zip' => null,
    'export_route' => 'dashboard.index',
    'table_id' => 'dataTable',
    'mapping_data' => [],
    'accessName' => null, // New: permission group name
])

@php
    $access = auth()->user()->getPermissionAccess($accessName);
    $hasAccess = $access->has_permission;
    $canCreate = $access->can_create;
@endphp

@if ($canCreate || $is_import || $is_export)
    <div class="d-flex @if ($canCreate) justify-content-center justify-content-md-between @else justify-content-end @endif gap-3 mb-5">
        @if ($canCreate)
            <x-button 
                type="button" 
                class="btn btn-primary" 
                onclick="window.location.href='{{ route($create_route) }}'"
            >
                <i class="ti ti-plus"></i> Tambah Data
            </x-button>
        @endif

        <div class="d-flex justify-content-end gap-3">
            @if ($canCreate && $is_import)
                <x-button 
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                    >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
            @endif
            
            @if ($is_export)
                <x-modal-file-import 
                    action="{{ route($import_route) }}" 
                    id="modalFileImport" 
                    title="{{ $title }}" 
                    accept="{{ $accept }}" 
                    label="{{ $label }}"
                    template_link="{{ asset('templates/' . $template) }}"
                    template_link_zip="{{ $template_zip ? asset('templates/' . $template_zip) : null }}"
                />
                <x-export-button 
                    tableId="{{ $table_id }}"
                    exportUrl="{{ route($export_route) }}"
                    :mapping_data="$mapping_data"
                />
            @endif
        </div>
    </div>
@endif