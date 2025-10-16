@props([
    'is_import_export' => true,
    'create_route' => 'dashboard.index',
    'import_route' => 'dashboard.index',
    'title' => 'Data',
    'accept' => '.xlsx,.xls,.csv,.zip',
    'label' => 'Pilih file Excel/CSV/ZIP',
    'template' => '',
    'template_zip' => null,
    'export_route' => 'dashboard.index',
    'table_id' => 'dataTable',
    'mapping_data' => [],
    'role_akses' => [],
    'can_create' => [],
])

@if (!empty($role_akses) && in_array(auth()->user()->roles->id, $role_akses))
<div class="d-flex @if (!empty($can_create) && in_array(auth()->user()->roles->id, $can_create)) justify-content-center justify-content-md-between @else justify-content-end @endif gap-3 mb-5">
    @if (!empty($can_create) && in_array(auth()->user()->roles->id, $can_create))
        <x-button 
            type="button" 
            class="btn btn-primary" 
            onclick="window.location.href='{{ route($create_route) }}'"
        >
            <i class="ti ti-plus"></i> Tambah Data
        </x-button>
    @endif

    @if ($is_import_export)
        <div class="d-flex justify-content-end gap-3">
            <x-button 
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalFileImport"
            >
                <i class="ti ti-file-import"></i> Import
            </x-button>
            <x-modal-file-import 
                action="{{ route($import_route) }}" 
                id="modalFileImport" 
                title="{{ $title }}" 
                accept="{{ $accept }}" 
                label="{{ $label }}"
                template_link="{{ asset('templates/' . $template) }}"
                template_link_zip="{{ $template_zip ? asset('templates/' . $template_zip) : null }}"
                :mapping_data="$mapping_data"
            />
            <x-export-button 
                tableId="{{ $table_id }}"
                exportUrl="{{ route($export_route) }}"
            />
        </div>
    @endif
</div>
@endif