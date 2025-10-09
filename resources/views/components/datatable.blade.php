@props([
    'id' => 'datatable',
    'data' => null,
    'columns' => [],
    'searching' => true,
    'ordering' => true,
    'paging' => true,
    'info' => true,
    'responsive' => true,
    'language' => [],
    'pageLength' => 5,
    'lengthChange' => true,
    'autoWidth' => false,
    'dom' => 'lfrtip',
    'ajax' => null,
    'serverSide' => false,
    'columnFilters' => [], // Format: [['type' => 'select', 'column' => 0, 'label' => 'Status', 'options' => ['active' => 'Aktif', 'inactive' => ['display' => 'Tidak Aktif']]]]
    'themeColor' => '#007bff',
    'customSearch' => false,
    'customLength' => false,
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'lengthOptions' => [5, 10, 25, 50, 100]
])

@php
    // Untuk client-side datatable, offset selalu 0 karena pagination ditangani oleh DataTable
    $offset = 0;
@endphp

<div class="datatable-wrapper">
    <!-- Custom Search and Length Controls -->
    @if($customSearch || $customLength)
    <div class="datatable-custom-controls mb-3">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
            @if($customLength)
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted fw-medium">Tampilkan</span>
                    <select class="form-select form-select-sm custom-length-select" id="customLength{{ $id }}" style="width: 100px;">
                        {{-- Opsi panjang halaman --}}
                        @foreach($lengthOptions as $option)
                            <option value="{{ $option }}" @if($option == $pageLength) selected @endif>{{ $option }}</option>
                        @endforeach
                    </select>
                    <span class="text-muted fw-medium">data</span>
                </div>
            </div>
            @endif
            
            @if($customSearch)
            <div class="">
                <div class="position-relative" style="min-width: 280px;">
                    <input type="text" 
                           class="form-control custom-search-input" 
                           placeholder="{{ $searchPlaceholder }}" 
                           id="customSearch{{ $id }}">
                    <button type="button"
                            class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 p-1 custom-search-clear d-none"
                            title="Hapus pencarian"
                            id="searchClearBtn{{ $id }}">
                        <i class="ti ti-x"></i>
                    </button>
                    <div class="position-absolute top-50 end-0 translate-middle-y me-2 text-muted custom-search-icon">
                        <i class="ti ti-search"></i>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Custom Column Filters -->
    @if(!empty($columnFilters))
    <div class="datatable-filters mb-3 p-3 bg-light border-bottom">
        <div class="d-flex flex-column flex-md-row gap-3 align-items-center">
            @foreach($columnFilters as $filter)
                <div class="col-md-{{ $filter['width'] ?? '3' }}">
                    <label class="form-label small text-muted">{{ $filter['label'] }}</label>
                    @if($filter['type'] === 'select')
                        <select class="form-select form-select-sm column-filter select2-single" 
                                data-column="{{ $filter['column'] }}" 
                                data-type="select">
                            <option value="">{{ $filter['placeholder'] ?? 'Semua' }}</option>
                            @if(isset($filter['options']))
                                @foreach($filter['options'] as $key => $option)
                                    @if(is_array($option))
                                        {{-- Format: ['value' => 'val', 'label' => 'Label'] atau ['value' => 'val', 'name' => 'Name'] --}}
                                        @if(isset($option['value']) && (isset($option['label']) || isset($option['name'])))
                                            <option value="{{ $option['value'] }}">
                                                {{ $option['label'] ?? $option['name'] ?? $option['display'] ?? $option['value'] }}
                                            </option>
                                        {{-- Format: ['value' => 'val', 'display' => 'Display'] --}}
                                        @elseif(isset($option['value']) && isset($option['display']))
                                            <option value="{{ $option['value'] }}">{{ $option['display'] }}</option>
                                        {{-- Format: [key => ['display' => 'Display']] --}}
                                        @elseif(isset($option['display']))
                                            <option value="{{ $key }}">{{ $option['display'] }}</option>
                                        {{-- Fallback untuk array dengan value sebagai key --}}
                                        @else
                                            <option value="{{ $key }}">{{ is_string($option) ? $option : $key }}</option>
                                        @endif
                                    @elseif(is_string($option))
                                        {{-- Format: [key => 'string'] --}}
                                        <option value="{{ $key }}">{{ $option }}</option>
                                    @else
                                        {{-- Fallback --}}
                                        <option value="{{ $key }}">{{ $key }}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    @elseif($filter['type'] === 'date')
                        <input type="date" class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="date"
                               placeholder="{{ $filter['placeholder'] ?? 'Pilih tanggal' }}">
                    @elseif($filter['type'] === 'daterange')
                        <div class="d-flex gap-1">
                            <input type="date" class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="start"
                                   placeholder="Dari">
                            <input type="date" class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="end"
                                   placeholder="Sampai">
                        </div>
                    @else
                        <input type="text" class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="text"
                               placeholder="{{ $filter['placeholder'] ?? 'Ketik untuk filter...' }}">
                    @endif
                </div>
            @endforeach
            <div class="col col-md-auto align-self-end">
                <button type="button" class="btn btn-outline-secondary btn-sm clear-filters">
                    <i class="ti ti-x"></i> Reset
                </button>
            </div>
        </div>
    </div>
    @endif

    <table id="{{ $id }}" class="table w-100 datatable-custom border rounded-3" style="width:100%">
        <thead class="table-light">
            @if (trim($head ?? ''))
                {{ $head }}
            @else
                <tr>
                    @foreach($columns as $column)
                        <th class="{{ $column['class'] ?? 'text-center' }}">{{ $column['title'] }}</th>
                    @endforeach
                </tr>
            @endif
        </thead>
        <tbody>
            @unless($ajax || $serverSide)
                @if (trim($body ?? ''))
                    {{ $body }}
                @elseif($data && count($data) > 0)
                    @foreach($data as $index => $item)
                        <tr>
                            @foreach($columns as $column)
                                <td class="{{ $column['class'] ?? 'text-start' }}">
                                    @if(isset($column['view']))
                                        @include($column['view'], ['item' => $item, 'index' => $index, 'offset' => $offset])
                                    @elseif(isset($column['data']))
                                        {{ data_get($item, $column['data']) }}
                                    @else
                                        {{-- empty cell if no data key provided --}}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif
            @endunless
        </tbody>
    </table>

    <!-- Custom Pagination Controls -->
    <div class="datatable-footer mt-3">
        <div class="row align-items-center justify-content-between">
            <div class="col-auto">
                <div class="datatable-info text-muted" id="datatableInfo{{ $id }}">
                    <!-- Info akan diupdate via JavaScript -->
                </div>
            </div>
            <div class="col-auto">
                <nav aria-label="Table pagination">
                    <div class="custom-pagination-wrapper d-flex align-items-center gap-1" id="customPagination{{ $id }}">
                        <!-- Pagination akan diupdate via JavaScript -->
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Root CSS Variables for Theme Colors */
:root {
    --datatable-theme-color: {{ $themeColor }};
    @php
        $hex = str_replace('#', '', $themeColor);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    @endphp
    --datatable-theme-color-rgb: {{ $r }}, {{ $g }}, {{ $b }};
    --datatable-theme-color-light: {{ $themeColor }}20;
    --datatable-theme-color-hover: {{ $themeColor }}15;
    --datatable-border-color: #dee2e6;
    --datatable-hover-bg: #f8f9fa;
    --datatable-disabled-bg: #f8f9fa;
    --datatable-disabled-border: #e9ecef;
    --datatable-disabled-color: #adb5bd;
    --datatable-text-color: #495057;
    --datatable-muted-color: #6c757d;
}

/* DataTable Wrapper */
.datatable-wrapper {
    background: white;
    border: 1px solid var(--datatable-border-color);
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    position: relative;
}

/* DataTable Custom Styling */
.datatable-custom {
    margin-bottom: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

.datatable-custom thead th {
    background-color: var(--datatable-hover-bg);
    color: var(--datatable-text-color);
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
    border-bottom: 2px solid var(--datatable-border-color);
    border-top: none;
    position: sticky;
    top: 0;
    z-index: 10;
}

.datatable-custom tbody td {
    text-align: left;
    vertical-align: middle;
    padding: 12px 8px;
    border-bottom: 1px solid #e9ecef;
    transition: background-color 0.15s ease-in-out;
}

.datatable-custom tbody tr:hover {
    background-color: var(--datatable-hover-bg);
}

.datatable-custom tbody tr:nth-child(even) {
    background-color: #fdfdfd;
}

.datatable-custom tbody tr:nth-child(even):hover {
    background-color: var(--datatable-hover-bg);
}

/* DataTables Wrapper */
.dataTables_wrapper {
    padding: 0;
}

/* Hide default DataTables controls */
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    display: none;
}

/* Custom Search and Length Controls */
.datatable-custom-controls {
    background: var(--datatable-hover-bg);
    border-bottom: 1px solid var(--datatable-border-color);
}

.datatable-custom-controls .custom-length-select {
    min-width: 70px;
    width: auto;
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 14px;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-length-select:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

.datatable-custom-controls .custom-search-input {
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 14px;
    padding: 8px 35px 8px 12px;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-search-input:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

.datatable-custom-controls .custom-search-clear {
    background: transparent;
    border: none;
    color: var(--datatable-muted-color);
    font-size: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-search-clear:hover {
    background-color: #e9ecef;
    color: var(--datatable-text-color);
}

.datatable-custom-controls .custom-search-icon {
    pointer-events: none;
    font-size: 14px;
}

/* Custom Pagination Footer */
.datatable-footer {
    background: var(--datatable-hover-bg);
    border-top: 1px solid var(--datatable-border-color);
    padding: 20px;
}

.datatable-info {
    color: var(--datatable-muted-color);
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}

.datatable-info::before {
    content: 'ℹ';
    color: var(--datatable-theme-color);
    font-size: 16px;
    font-weight: bold;
    opacity: 0.7;
}

.custom-pagination-wrapper .pagination-btn,
.custom-pagination-wrapper button.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    margin: 0 2px;
    font-size: 14px;
    font-weight: 500;
    color: var(--datatable-text-color);
    text-decoration: none;
    border: 1px solid var(--datatable-border-color) !important;
    border-radius: 8px;
    background: #ffffff !important;
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    min-width: 40px;
    min-height: 36px;
    text-align: center;
    line-height: 1;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    position: relative;
}

.custom-pagination-wrapper .pagination-btn.active {
    color: #ffffff !important;
    background: var(--datatable-theme-color) !important;
    border-color: var(--datatable-theme-color) !important;
    box-shadow: 0 3px 12px var(--datatable-theme-color-light) !important;
    font-weight: 600;
    transform: translateY(-1px);
}

.custom-pagination-wrapper .pagination-btn:hover:not(.disabled):not(.active) {
    color: #ffffff !important;
    background: var(--datatable-theme-color) !important;
    border-color: var(--datatable-theme-color) !important;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateY(-1px);
}

.custom-pagination-wrapper .pagination-btn:active:not(.disabled) {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
}

.custom-pagination-wrapper .pagination-btn.disabled {
    color: var(--datatable-disabled-color) !important;
    background: var(--datatable-disabled-bg) !important;
    border-color: var(--datatable-disabled-border) !important;
    cursor: not-allowed;
    opacity: 0.6;
    box-shadow: none;
}

.custom-pagination-wrapper .pagination-btn.disabled:hover {
    color: var(--datatable-disabled-color) !important;
    background: var(--datatable-disabled-bg) !important;
    border-color: var(--datatable-disabled-border) !important;
    box-shadow: none;
    transform: none;
}

.custom-pagination-wrapper .pagination-btn.prev,
.custom-pagination-wrapper .pagination-btn.next {
    font-weight: 500;
    padding: 8px 16px;
    font-size: 13px;
}

.custom-pagination-wrapper .pagination-btn.prev::before {
    content: '‹';
    margin-right: 4px;
    font-size: 16px;
    font-weight: bold;
}

.custom-pagination-wrapper .pagination-btn.next::after {
    content: '›';
    margin-left: 4px;
    font-size: 16px;
    font-weight: bold;
}

/* Additional pagination wrapper styling */
.custom-pagination-wrapper {
    gap: 4px !important;
}

/* Ensure buttons are properly styled */
.custom-pagination-wrapper button {
    border: none;
    outline: none;
}

.custom-pagination-wrapper button:focus {
    outline: none;
    box-shadow: 0 0 0 3px var(--datatable-theme-color-light);
}
.datatable-filters {
    border-radius: 8px 8px 0 0;
    background: linear-gradient(135deg, var(--datatable-hover-bg) 0%, #e9ecef 100%);
    border-bottom: 1px solid var(--datatable-border-color);
}

.datatable-filters .form-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    color: var(--datatable-text-color);
}

.datatable-filters .form-select,
.datatable-filters .form-control {
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 13px;
    padding: 6px 10px;
    height: 34px;
    transition: all 0.15s ease-in-out;
}

.datatable-filters .form-select:focus,
.datatable-filters .form-control:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

.datatable-filters .btn {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 4px;
    height: 34px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.datatable-filters .d-flex {
    gap: 6px;
}

.datatable-filters .d-flex .form-control {
    flex: 1;
}

/* DataTable Processing Indicator */
.dataTables_processing {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    background: rgba(255, 255, 255, 0.95) !important;
    border: 1px solid #ddd !important;
    border-radius: 8px !important;
    padding: 20px 30px !important;
    z-index: 9999 !important;
    font-size: 14px !important;
    color: var(--datatable-text-color) !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    display: block !important;
    width: auto !important;
    height: auto !important;
    margin: 0 !important;
    text-align: center !important;
    font-weight: 500 !important;
}

.dataTables_processing:before {
    content: '';
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 2px solid var(--datatable-theme-color);
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 10px;
    vertical-align: middle;
}

/* Loading Backdrop */
.datatable-wrapper.loading::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.7);
    z-index: 9998;
    pointer-events: all;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive Controls */
.datatable-custom .dtr-control:before {
    content: '+';
    display: inline-block;
    color: var(--datatable-theme-color);
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    border-radius: 12px;
    border: 1px solid var(--datatable-theme-color);
    width: 16px;
    height: 16px;
    line-height: 14px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.datatable-custom .dtr-control.dtr-expanded:before {
    content: '-';
    background-color: var(--datatable-theme-color);
    color: white;
}

/* Responsive Detail Rows */
.datatable-custom .dtr-details {
    background-color: var(--datatable-hover-bg);
    border-top: 1px solid var(--datatable-border-color);
}

.datatable-custom .dtr-details .container-fluid {
    background-color: white;
    border-radius: 4px;
    border: 1px solid #e9ecef;
    margin: 8px 0;
    max-width: 100%;
}

.datatable-custom .dtr-details .row {
    margin-left: 0;
    margin-right: 0;
    align-items: center;
    min-height: 32px;
}

.datatable-custom .dtr-details .row:last-child {
    margin-bottom: 0 !important;
}

.datatable-custom .dtr-details .col-4 {
    padding-left: 12px;
    padding-right: 8px;
    font-size: 13px;
    line-height: 1.4;
}

.datatable-custom .dtr-details .col-1 {
    padding-left: 4px;
    padding-right: 4px;
    font-size: 13px;
    color: var(--datatable-muted-color);
}

.datatable-custom .dtr-details .col-7 {
    padding-left: 8px;
    padding-right: 12px;
    font-size: 13px;
    line-height: 1.4;
    word-wrap: break-word;
}

/* Clear floats and ensure proper layout */
.dataTables_wrapper:after {
    content: "";
    display: table;
    clear: both;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .datatable-custom-controls .row {
        flex-direction: column;
        text-align: center;
        gap: 15px !important;
    }
    
    .datatable-custom-controls .custom-search-input {
        width: 100%;
        min-width: 100%;
    }
    
    .datatable-footer .row {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .datatable-info {
        justify-content: center;
        margin-bottom: 10px;
    }
    
    .custom-pagination-wrapper {
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }
    
    .custom-pagination-wrapper .pagination-btn {
        padding: 6px 10px;
        min-width: 36px;
        min-height: 32px;
        font-size: 13px;
        margin: 1px;
    }
    
    .custom-pagination-wrapper .pagination-btn.prev,
    .custom-pagination-wrapper .pagination-btn.next {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .custom-pagination-wrapper .pagination-btn.prev::before,
    .custom-pagination-wrapper .pagination-btn.next::after {
        font-size: 14px;
    }
}

/* Custom class overrides */
.datatable-custom .text-center {
    text-align: center !important;
}

.datatable-custom .text-start {
    text-align: left !important;
}

.datatable-custom .text-end {
    text-align: right !important;
}

/* Empty state */
.dataTables_empty {
    text-align: center;
    padding: 40px 20px;
    color: var(--datatable-muted-color);
    font-style: italic;
}

/* Loading state */
.datatable-custom.loading {
    opacity: 0.7;
    pointer-events: none;
}
</style>
@endpush

@push('scripts')
<script>
    $(function() {
        const $table = $('#{{ $id }}');

        if (!$.fn.DataTable) {
            console.error('DataTables library not loaded');
            return;
        }

        @php
            // Adjust DOM based on custom controls  
            $domString = 'rt'; // Only show table and responsive control, hide default pagination and info
            if ($customSearch && $customLength) {
                $domString = 'rt'; // Remove all built-in controls
            } elseif ($customSearch) {
                $domString = 'rt'; // Remove built-in filter and pagination
            } elseif ($customLength) {
                $domString = 'rt'; // Remove built-in length and pagination
            }
        @endphp

        const dtOptions = {
            searching: {{ $searching ? 'true' : 'false' }},
            ordering: {{ $ordering ? 'true' : 'false' }},
            paging: {{ $paging ? 'true' : 'false' }},
            info: {{ $info ? 'true' : 'false' }},
            pageLength: {{ $pageLength }},
            lengthChange: {{ $lengthChange ? 'true' : 'false' }},
            autoWidth: {{ $autoWidth ? 'true' : 'false' }},
            dom: '{{ $domString }}',
            processing: false,
            @if($serverSide)
            serverSide: true,
            @endif
            @if($ajax)
            ajax: {!! json_encode($ajax) !!},
            @endif
            language: {
                ...{!! json_encode($language) !!},
                emptyTable: "Data tidak tersedia",
                zeroRecords: "Data tidak ditemukan",
                processing: "Sedang memuat data...",
                loadingRecords: "Memuat data...",
                search: "",
                searchPlaceholder: "Ketik untuk mencari...",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
            @php
                $columnDefs = [];
                foreach($columns as $index => $column) {
                    $colDef = [];
                    
                    if (isset($column['orderable']) && $column['orderable'] === false) {
                        $colDef[] = '"orderable": false';
                    }
                    if (isset($column['searchable']) && $column['searchable'] === false) {
                        $colDef[] = '"searchable": false';
                    }
                    if (isset($column['className'])) {
                        $colDef[] = '"className": "' . $column['className'] . '"';
                    }
                    if (isset($column['width'])) {
                        $colDef[] = '"width": "' . $column['width'] . '"';
                    }
                    if (isset($column['priority'])) {
                        $colDef[] = '"responsivePriority": ' . (int)$column['priority'];
                    }
                    if (isset($column['type'])) {
                        $colDef[] = '"type": "' . $column['type'] . '"';
                    }
                    
                    if (!empty($colDef)) {
                        $columnDefs[] = '{ ' . implode(', ', $colDef) . ', "targets": ' . $index . ' }';
                    }
                }
            @endphp
            @if(!empty($columnDefs))
            ,columnDefs: [ {!! implode(',', $columnDefs) !!} ]
            @endif
            @if($ajax || $serverSide)
            ,columns: [
                @foreach($columns as $column)
                {
                    @if(isset($column['data']))
                    data: '{{ $column['data'] }}',
                    @else
                    data: null,
                    @endif
                    @if(isset($column['name']))
                    name: '{{ $column['name'] }}',
                    @endif
                    @if(isset($column['render']))
                    render: {!! $column['render'] !!},
                    @endif
                    @if(isset($column['defaultContent']))
                    defaultContent: '{{ $column['defaultContent'] }}'
                    @endif
                }@if(!$loop->last),@endif
                @endforeach
            ]
            @endif
        };

        @if($responsive)
        dtOptions.responsive = {
            details: {
                type: 'column',
                target: -1,
                renderer: function(api, rowIdx, columns) {
                    const hiddenCols = columns.filter(function(col) {
                        return col.hidden && (col.title || '').toString().trim() !== '';
                    });

                    if (!hiddenCols.length) return false;

                    const rows = hiddenCols.map(function(col) {
                        let value = col.data;
                        if (
                            value === null ||
                            value === undefined ||
                            (typeof value === 'string' && value.trim() === '')
                        ) {
                            value = '<span class="text-muted">-</span>';
                        }

                        return (
                            '<div class="row mb-2">' +
                                '<div class="col-4 text-muted fw-semibold text-end pe-2">' + col.title + '</div>' +
                                '<div class="col-1 text-center px-1">:</div>' +
                                '<div class="col-7 ps-2">' + value + '</div>' +
                            '</div>'
                        );
                    }).join('');

                    return '<div class="container-fluid px-0 py-3">' + rows + '</div>';
                }
            }
        };
        
        // Add responsive control column at the end
        dtOptions.columnDefs = dtOptions.columnDefs || [];
        dtOptions.columnDefs.push({
            className: 'dtr-control text-center',
            orderable: false,
            searchable: false,
            data: null,
            defaultContent: '',
            width: '30px',
            targets: -1
        });
        @endif

        try {
            // Pastikan DataTable sudah siap sebelum inisialisasi
            if ($table.hasClass('dataTable')) {
                $table.DataTable().destroy();
            }

            const dt = $table.DataTable(dtOptions);
            const $wrapper = $table.closest('.datatable-wrapper');
            
            console.log('DataTable initialized successfully');
            console.log('Table info:', dt.page.info());
            console.log('Total records:', dt.data().length);
            
            @if ($customSearch)
            // Custom search functionality
            const customSearchInput = document.getElementById('customSearch{{ $id }}');
            const searchClearBtn = document.getElementById('searchClearBtn{{ $id }}');
            const searchIcon = customSearchInput.parentElement.querySelector('.custom-search-icon');

            if (customSearchInput && searchClearBtn) {
                // Handle search input with live search
                customSearchInput.addEventListener('input', function() {
                    const searchValue = this.value;
                    dt.search(searchValue).draw();
                    
                    // Toggle clear button and icon visibility
                    if (searchValue) {
                        searchClearBtn.classList.remove('d-none');
                        searchIcon.style.display = 'none';
                    } else {
                        searchClearBtn.classList.add('d-none');
                        searchIcon.style.display = 'block';
                    }
                });

                // Handle clear button
                searchClearBtn.addEventListener('click', function() {
                    customSearchInput.value = '';
                    dt.search('').draw();
                    this.classList.add('d-none');
                    searchIcon.style.display = 'block';
                    customSearchInput.focus();
                });

                // Update clear button on page load
                if (customSearchInput.value) {
                    searchClearBtn.classList.remove('d-none');
                    searchIcon.style.display = 'none';
                } else {
                    searchClearBtn.classList.add('d-none');
                    searchIcon.style.display = 'block';
                }
            }
            @endif

            @if ($customLength)
            // Custom length functionality
            const customLengthSelect = document.getElementById('customLength{{ $id }}');
            
            if (customLengthSelect) {
                customLengthSelect.addEventListener('change', function() {
                    const newLength = parseInt(this.value);
                    console.log('Changing page length to:', newLength);
                    dt.page.len(newLength).draw();
                    setTimeout(updateCustomPagination, 100);
                });

                // Set initial value
                customLengthSelect.value = {{ $pageLength }};
                console.log('Initial page length set to:', customLengthSelect.value);
            }
            @endif
            
            // Custom processing events with backdrop
            $table.on('processing.dt', function(e, settings, processing) {
                if (processing) {
                    $wrapper.addClass('loading');
                } else {
                    $wrapper.removeClass('loading');
                }
            });

            // Custom pagination and info update with CSS variables
            function updateCustomPagination() {
                const info = dt.page.info();
                const customInfo = document.getElementById('datatableInfo{{ $id }}');
                const customPagination = document.getElementById('customPagination{{ $id }}');

                console.log('Updating pagination:', info); // Debug log

                // Update info
                if (customInfo) {
                    if (info.recordsTotal === 0) {
                        customInfo.innerHTML = 'Tidak ada data yang tersedia';
                    } else {
                        customInfo.innerHTML = `Menampilkan ${info.start + 1} sampai ${info.end} dari ${info.recordsTotal} data`;
                        console.log(`Info: Showing ${info.start + 1} to ${info.end} of ${info.recordsTotal} total records`);
                    }
                }

                // Update pagination - always show if there's data
                if (customPagination) {
                    if (info.recordsTotal === 0) {
                        customPagination.innerHTML = '';
                        return;
                    }

                    let paginationHTML = '';
                    const currentPage = info.page + 1;
                    const totalPages = info.pages;

                    console.log('Current page:', currentPage, 'Total pages:', totalPages); // Debug log

                    // Base button styles using actual theme color values
                    const themeColor = '{{ $themeColor }}' || '#0d6efd';
                    console.log('Using theme color:', themeColor); // Debug log
                    const baseStyle = 'display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; margin: 0 2px; font-size: 14px; font-weight: 500; text-decoration: none; border-radius: 8px; transition: all 0.2s ease-in-out; cursor: pointer; min-width: 40px; min-height: 36px; text-align: center; line-height: 1; box-shadow: 0 1px 3px rgba(0,0,0,0.08);';
                    const activeStyle = `${baseStyle} background: ${themeColor}; border: 1px solid ${themeColor}; color: #ffffff; font-weight: 600; box-shadow: 0 3px 10px ${themeColor}40;`;
                    const disabledStyle = `${baseStyle} background: #f8f9fa; border: 1px solid #e9ecef; color: #adb5bd; cursor: not-allowed; opacity: 0.6;`;
                    const normalStyle = `${baseStyle} background: #ffffff; border: 1px solid #dee2e6; color: #495057;`;

                    // Show pagination even for single page to maintain consistency
                    if (totalPages <= 1) {
                        paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                        paginationHTML += `<button class="pagination-btn active" style="${activeStyle}" data-page="1">1</button>`;
                        paginationHTML += `<button class="pagination-btn next disabled" style="${disabledStyle}">›</button>`;
                    } else {
                        // Previous button
                        if (currentPage > 1) {
                            paginationHTML += `<button class="pagination-btn prev" style="${normalStyle}" data-page="${currentPage - 1}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">‹</button>`;
                        } else {
                            paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                        }

                        // Page numbers
                        let startPage = Math.max(1, currentPage - 2);
                        let endPage = Math.min(totalPages, currentPage + 2);

                        // First page
                        if (startPage > 1) {
                            paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="1" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">1</button>`;
                            if (startPage > 2) {
                                paginationHTML += `<span class="pagination-btn disabled" style="${disabledStyle}">...</span>`;
                            }
                        }

                        // Page range
                        for (let i = startPage; i <= endPage; i++) {
                            const isActive = i === currentPage;
                            if (isActive) {
                                paginationHTML += `<button class="pagination-btn active" style="${activeStyle}" data-page="${i}">${i}</button>`;
                            } else {
                                paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="${i}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">${i}</button>`;
                            }
                        }

                        // Last page
                        if (endPage < totalPages) {
                            if (endPage < totalPages - 1) {
                                paginationHTML += `<span class="pagination-btn disabled" style="${disabledStyle}">...</span>`;
                            }
                            paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="${totalPages}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">${totalPages}</button>`;
                        }

                        // Next button
                        if (currentPage < totalPages) {
                            paginationHTML += `<button class="pagination-btn next" style="${normalStyle}" data-page="${currentPage + 1}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">›</button>`;
                        } else {
                            paginationHTML += `<button class="pagination-btn next disabled" style="${disabledStyle}">›</button>`;
                        }
                    }

                    customPagination.innerHTML = paginationHTML;
                    console.log('Pagination HTML set:', paginationHTML); // Debug log

                    // Add click handlers
                    customPagination.querySelectorAll('.pagination-btn:not(.disabled)').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const page = parseInt(this.getAttribute('data-page'));
                            if (page && page !== currentPage) {
                                dt.page(page - 1).draw('page');
                            }
                        });
                    });
                }
            }

            // Update pagination on draw
            $table.on('draw.dt', function() {
                console.log('Table drawn, page info:', dt.page.info());
                updateCustomPagination();
            });

            // Update pagination on initialization
            $table.on('init.dt', function() {
                console.log('Table initialized, page info:', dt.page.info());
                setTimeout(updateCustomPagination, 100);
            });

            // Initial pagination update with delay to ensure DataTable is ready
            setTimeout(function() {
                console.log('Force pagination update, page info:', dt.page.info());
                updateCustomPagination();
            }, 200);
            
            // Show loading on initialization for client-side tables
            @unless($ajax || $serverSide)
            setTimeout(function() {
                console.log('Client-side table ready, page info:', dt.page.info());
                updateCustomPagination();
            }, 100);
            @endunless
            
            // Custom column filters
            $('.column-filter').on('keyup change', function() {
                const columnIndex = $(this).data('column');
                const filterType = $(this).data('type');
                let value = $(this).val();
                
                if (filterType === 'daterange') {
                    const rangeType = $(this).data('range');
                    const otherInput = $(this).siblings('.column-filter');
                    const otherValue = otherInput.val();
                    
                    if (rangeType === 'start' && value && otherValue) {
                        value = value + '|' + otherValue;
                    } else if (rangeType === 'end' && value && otherValue) {
                        value = otherValue + '|' + value;
                    } else {
                        value = '';
                    }
                }
                
                if (filterType === 'daterange') {
                    // Custom regex for date range
                    dt.column(columnIndex).search(value, true, false).draw();
                } else {
                    dt.column(columnIndex).search(value).draw();
                }
            });
            
            // Clear all filters
            $('.clear-filters').on('click', function() {
                $('.column-filter').val('');
                dt.search('').columns().search('').draw();
            });
            
            // Custom events
            $table.on('draw.dt', function() {
                console.log('DataTable redrawn');
            });
            
            // Show processing on search/sort
            $table.on('search.dt order.dt', function() {
                dt.processing(true);
                setTimeout(function() {
                    dt.processing(false);
                }, 200);
            });
            
        } catch (e) {
            console.error('DataTable initialization error:', e);
        }
    });
</script>
@endpush
