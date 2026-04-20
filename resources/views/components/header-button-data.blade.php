@props([
    'is_import' => false,
    'is_export' => false,
    'create_route' => 'dashboard.index',
    'import_route' => 'dashboard.index',
    'title' => 'Data',
    'accept' => '.xlsx,.zip',
    'template' => null,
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

                <x-modal 
                    action="{{ route($import_route) }}" 
                    id="modalFileImport" 
                    title="{{ $title }}" 
                    :isImport="true"
                >
                    <div class="d-flex flex-column gap-2 mb-3">
                        <label for="fileImportInput" class="form-label">Masukkan file {{ $accept }}<span class="text-danger">*</span></label>
                        <input type="file" name="file" id="fileImportInput" class="form-control @error('file') is-invalid @enderror" accept="{{ $accept }}" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="progress" id="progress" style="display: none;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div id="importErrorBox" class="alert alert-danger d-none mt-2" style="max-height: 300px; overflow-y: auto;">
                            <div class="d-flex align-items-start">
                                <i class="ti ti-alert-circle fs-5 me-2 flex-shrink-0"></i>
                                <div class="flex-grow-1" id="importErrorContent"></div>
                            </div>
                        </div>
                        <span>
                            Untuk mengimpor data, pastikan value data sesuai dan tidak salah, pastikan file yang diunggah sesuai dengan format yang telah ditentukan.
                            <br />
                            <span class="text-danger">Jika ada kesalahan selama upload, terdapat ketidakcocokan dengan data.</span>
                            <br>
                            @if($template_zip)
                                <a href="{{ asset('templates/' . $template_zip) }}" class="btn btn-outline-primary p-2 mt-3" download>
                                    <i class="ti ti-file-download me-2"></i>
                                    Download ZIP
                                </a>
                            @endif
                            
                            @if ($template)
                                <a href="{{ asset('templates/' . $template) }}" class="btn btn-outline-primary p-2 mt-3" download>
                                    <i class="ti ti-file-download me-2"></i>
                                    Download Format Excel
                                </a>
                            @endif
                        </span>
                    </div>
                </x-modal>
            @endif
            
            @if ($is_export)
                <x-export-button 
                    tableId="{{ $table_id }}"
                    exportUrl="{{ route($export_route) }}"
                    :mapping_data="$mapping_data"
                />
            @endif
        </div>
    </div>
@endif