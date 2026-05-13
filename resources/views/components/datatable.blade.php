<link rel="stylesheet" href={{ asset('/css/datatable.css') }} />

@props([
    // Basic Configuration
    'id' => 'datatable',
    'data' => null,
    'columns' => [],
    
    // DataTable Features
    'searching' => true,
    'ordering' => true,
    'paging' => false,
    'info' => true,
    'responsive' => true,
    'pageLength' => 5,
    'lengthChange' => true,
    'autoWidth' => false,
    
    // Advanced Options
    'dom' => 'lfrtip',
    'ajax' => null,
    'serverSide' => false,
    'language' => [],
    
    // Custom Features
    'columnFilters' => [],
    'themeColor' => '#007bff',
    'customSearch' => false,
    'customLength' => false,
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'lengthOptions' => [5, 10, 25, 50, 100],
    'paginationWindow' => 0,
])

{{-- Initialize Variables --}}
@php
    $offset = 0; // For client-side datatable, offset is always 0
    $domString = 'rt'; // Hide default controls if custom controls are enabled
@endphp

{{-- Main Wrapper --}}
<div class="datatable-wrapper">
    
    {{-- ============================================
         CUSTOM SEARCH & LENGTH CONTROLS SECTION
         ============================================ --}}
    @if($customSearch || $customLength)
    <div class="datatable-custom-controls mb-3">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
            
            {{-- Length Selector --}}
            @if($customLength)
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted fw-medium">Tampilkan</span>
                    <select class="form-select form-select-sm custom-length-select" 
                            id="customLength{{ $id }}" 
                            style="width: 75px;">
                        @foreach($lengthOptions as $option)
                            <option value="{{ $option }}" {{ $option == $pageLength ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-muted fw-medium">data</span>
                </div>
            </div>
            @endif
            
            {{-- Search Input --}}
            @if($customSearch)
            <div class="col-auto">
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

    {{-- ============================================
         COLUMN FILTERS SECTION
         ============================================ --}}
    @if(!empty($columnFilters))
    <div class="datatable-filters mb-3 p-3 bg-light border-bottom">
        <div class="d-flex flex-column flex-md-row gap-3 align-items-center">
            
            @foreach($columnFilters as $filter)
                <div class="col-md-{{ $filter['width'] ?? '3' }}">
                    <label class="form-label small text-muted">{{ $filter['label'] }}</label>
                    
                    {{-- Select Filter --}}
                    @if($filter['type'] === 'select')
                        @php
                            $filterDefault = $filter['default'] ?? null;
                            $showPlaceholder = !isset($filter['placeholder']) || $filter['placeholder'] !== false;
                        @endphp
                        <select class="form-select form-select-sm column-filter select2-single" 
                                data-column="{{ $filter['column'] }}" 
                                data-type="select">
                            @if($showPlaceholder)
                                <option value="" @if($filterDefault === null || $filterDefault === '') selected @endif>
                                    {{ $filter['placeholder'] ?? 'Semua' }}
                                </option>
                            @endif
                            @if(isset($filter['options']))
                                @foreach($filter['options'] as $key => $option)
                                    @php
                                        $optValue = is_array($option) ? ($option['value'] ?? $key) : $key;
                                        $optLabel = is_array($option)
                                            ? ($option['label'] ?? $option['name'] ?? $option['display'] ?? $option['value'] ?? $key)
                                            : $option;
                                        $isSelected = $filterDefault !== null && (string) $filterDefault === (string) $optValue;
                                    @endphp
                                    <option value="{{ $optValue }}" @if($isSelected) selected @endif>{{ $optLabel }}</option>
                                @endforeach
                            @endif
                        </select>
                    
                    {{-- Date Filter --}}
                    @elseif($filter['type'] === 'date')
                        <input type="date" 
                               class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="date"
                               placeholder="{{ $filter['placeholder'] ?? 'Pilih tanggal' }}">
                    
                    {{-- Date Range Filter --}}
                    @elseif($filter['type'] === 'daterange')
                        <div class="d-flex gap-1">
                            <input type="date" 
                                   class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="start"
                                   placeholder="Dari">
                            <input type="date" 
                                   class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="end"
                                   placeholder="Sampai">
                        </div>
                    
                    {{-- Text Filter --}}
                    @else
                        <input type="text" 
                               class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="text"
                               placeholder="{{ $filter['placeholder'] ?? 'Ketik untuk filter...' }}">
                    @endif
                    
                </div>
            @endforeach
            
            {{-- Clear Filters Button --}}
            <div class="col col-md-auto align-self-end">
                <button type="button" class="btn btn-outline-secondary btn-sm clear-filters" style="padding: 12px 6px;">
                    <i class="ti ti-x"></i> Reset
                </button>
            </div>
            
        </div>
    </div>
    @endif

    {{-- ============================================
         DATA TABLE SECTION
         ============================================ --}}
    <div class="table-responsive-md" style="position: relative;">
        {{-- Loading Overlay - Show by default for server-side/ajax --}}
        <div class="datatable-loading-overlay" id="loadingOverlay{{ $id }}" 
             @if($serverSide || $ajax) style="display: flex;" @else style="display: none;" @endif>
            <div class="datatable-spinner-container">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted fw-medium">Memuat data...</p>
            </div>
        </div>
        
        <table id="{{ $id }}" class="table w-100 datatable-custom border rounded-3 datatable-loading" style="width:100%;">
        <thead class="table-light">
            @if (trim($head ?? ''))
                {{ $head }}
            @else
                <tr>
                    @foreach($columns as $column)
                        @php
                            $thClass = $column['class'] ?? 'text-center';
                            if (isset($column['priority'])) {
                                $thClass .= ' priority-' . $column['priority'];
                            }
                        @endphp
                        <th class="{{ $thClass }}" 
                            @if(isset($column['width'])) style="width: {{ $column['width'] }};" @endif>
                            {{ $column['title'] }}
                        </th>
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
                                <td class="{{ $column['class'] ?? 'text-center' }}">
                                    @if(isset($column['view']))
                                        @include($column['view'], [
                                            'item' => $item, 
                                            'index' => $index, 
                                            'offset' => $offset
                                        ])
                                    @elseif(isset($column['data']))
                                        {{ data_get($item, $column['data']) }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif
            @endunless
        </tbody>
    </table>
    </div>

    {{-- ============================================
         PAGINATION & INFO SECTION
         ============================================ --}}
    @if($paging)
    <div class="datatable-footer mt-3">
        <div class="row align-items-center justify-content-between">
            <div class="col-auto">
                <div class="datatable-info text-muted" id="datatableInfo{{ $id }}">
                    {{-- Will be updated via JavaScript --}}
                </div>
            </div>
            <div class="col-auto">
                <nav aria-label="Table pagination">
                    <div class="custom-pagination-wrapper d-flex align-items-center gap-1" 
                         id="customPagination{{ $id }}">
                        {{-- Will be updated via JavaScript --}}
                    </div>
                </nav>
            </div>
        </div>
    </div>
    @endif
    
</div>

{{-- ============================================
     SCRIPTS SECTION
     ============================================ --}}
@push('scripts')
<script>
$(function() {
    'use strict';
    
    // ============================================
    // INITIALIZATION
    // ============================================
    const $table = $('#{{ $id }}');
    const tableId = '{{ $id }}';

    // Check if DataTables library is loaded
    if (!$.fn.DataTable) {
        console.error('[DataTable] DataTables library not loaded');
        return;
    }

    @php
        // Adjust DOM based on custom controls
        $domString = 'rt'; // Default: only table and responsive control
    @endphp

    // ============================================
    // DATATABLE OPTIONS
    // ============================================
    const dtOptions = {
        // Basic Options
        searching: {{ $searching ? 'true' : 'false' }},
        ordering: {{ $ordering ? 'true' : 'false' }},
        paging: {{ $paging ? 'true' : 'false' }},
        info: {{ $info ? 'true' : 'false' }},
        pageLength: {{ $pageLength }},
        lengthChange: {{ $lengthChange ? 'true' : 'false' }},
        autoWidth: {{ $autoWidth ? 'true' : 'false' }},
        dom: '{{ $domString }}',
        buttons: [
            'colvis'
        ],
        processing: true,
        
        @if($serverSide)
        // Server-Side Processing
        serverSide: true,
        @endif
        
        @if($ajax)
        // AJAX Configuration
        ajax: {
            url: {!! json_encode($ajax) !!},
            data: function(d) {
                // Collect custom column filters dynamically
                $('.column-filter').each(function() {
                    const column = $(this).data('column');
                    const value = $(this).val();
                    if (value) {
                        d['filter_col_' + column] = value;
                    }
                });
            }
        },
        @endif
        
        // Language Configuration
        language: {
            ...{!! json_encode($language) !!},
            emptyTable: "Data tidak tersedia",
            zeroRecords: "Data tidak ditemukan",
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
        // Column Definitions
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
                
                // Auto-set className to 'text-center' if column name is 'DT_RowIndex' and className not already set
                if (isset($column['name']) && $column['name'] === 'DT_RowIndex' && !isset($column['className'])) {
                    $colDef[] = '"className": "text-center"';
                } elseif (isset($column['className'])) {
                    $colDef[] = '"className": "' . $column['className'] . '"';
                }
                
                // Auto-set width to 5% if column name is 'action' or 'DT_RowIndex' and width not already set
                if (isset($column['name']) && (strtolower($column['name']) === 'action' || $column['name'] === 'DT_RowIndex') && !isset($column['width'])) {
                    $colDef[] = '"width": "5%"';
                } elseif (isset($column['width'])) {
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
        // Columns Configuration (for AJAX/Server-Side)
        @if($ajax || $serverSide)
        ,columns: [
            @foreach($columns as $column)
            {
                @if(isset($column['data']) && $column['data'] !== null)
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

    // ============================================
    // RESPONSIVE CONFIGURATION
    // ============================================
    @if($responsive)
    dtOptions.responsive = {
        details: {
            type: 'inline',
            target: 'td:first-child',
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
                        '<tr>' +
                            '<td class="fw-semibold text-muted" style="width: 150px; padding: 8px 12px;">' + col.title + ': <br/> ' + value + '</td>' +
                        '</tr>'
                    );
                }).join('');

                return $('<table class="table table-sm table-borderless mb-0" style="background: #f8f9fa;"/>')
                    .append('<tbody>' + rows + '</tbody>');
            }
        }
    };
    @endif

    // ============================================
    // DATATABLE INITIALIZATION
    // ============================================
    try {
        // Destroy existing instance if any
        if ($table.hasClass('dataTable')) {
            $table.DataTable().destroy();
        }

        const dt = $table.DataTable(dtOptions);
        const $wrapper = $table.closest('.datatable-wrapper');
        const $loadingOverlay = $('#loadingOverlay{{ $id }}');
        
        // Hide overlay after initial load
        $loadingOverlay.fadeOut(300);
        
        // Remove loading state after initialization
        $table.removeClass('datatable-loading').addClass('datatable-ready');
        
        // Show/hide loading overlay on subsequent processing (for server-side/ajax)
        @if($serverSide || $ajax)
        $table.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $loadingOverlay.fadeIn(200);
            } else {
                $loadingOverlay.fadeOut(200);
            }
        });
        
        // Also show overlay when ajax starts (before processing event)
        $table.on('preXhr.dt', function() {
            $loadingOverlay.fadeIn(200);
        });
        
        // Hide overlay after ajax complete
        $table.on('xhr.dt', function() {
            $loadingOverlay.fadeOut(200);
        });
        @endif
            
        // ============================================
        // CUSTOM SEARCH FUNCTIONALITY
        // ============================================
        @if ($customSearch)
        const customSearchInput = document.getElementById('customSearch' + tableId);
        const searchClearBtn = document.getElementById('searchClearBtn' + tableId);
        const searchIcon = customSearchInput?.parentElement.querySelector('.custom-search-icon');

        if (customSearchInput && searchClearBtn) {
            // Live search dengan debounce supaya tidak query per keystroke
            let searchTimer = null;
            const runSearch = (value) => {
                // Gunakan search regex=false, smart=true di sisi client; server pakai smart(true)
                dt.search(value, false, true).draw();
            };

            customSearchInput.addEventListener('input', function() {
                const searchValue = this.value;

                // Toggle clear button dan icon segera
                if (searchValue) {
                    searchClearBtn.classList.remove('d-none');
                    if (searchIcon) searchIcon.style.display = 'none';
                } else {
                    searchClearBtn.classList.add('d-none');
                    if (searchIcon) searchIcon.style.display = 'block';
                }

                if (searchTimer) clearTimeout(searchTimer);
                searchTimer = setTimeout(() => runSearch(searchValue), 350);
            });

            // Tekan Enter -> langsung cari tanpa menunggu debounce
            customSearchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (searchTimer) clearTimeout(searchTimer);
                    runSearch(this.value);
                }
            });

            // Clear button click
            searchClearBtn.addEventListener('click', function() {
                customSearchInput.value = '';
                if (searchTimer) clearTimeout(searchTimer);
                dt.search('').draw();
                this.classList.add('d-none');
                if (searchIcon) searchIcon.style.display = 'block';
                customSearchInput.focus();
            });

            // Initialize button state
            if (customSearchInput.value) {
                searchClearBtn.classList.remove('d-none');
                if (searchIcon) searchIcon.style.display = 'none';
            }
        }
        @endif

        // ============================================
        // CUSTOM LENGTH SELECTOR
        // ============================================
        @if ($customLength)
        const customLengthSelect = document.getElementById('customLength' + tableId);
        
        if (customLengthSelect) {
            customLengthSelect.addEventListener('change', function() {
                const newLength = parseInt(this.value);
                dt.page.len(newLength).draw();
                setTimeout(updateCustomPagination, 100);
            });

            // Set initial value
            customLengthSelect.value = {{ $pageLength }};
        }
        @endif
            
        // ============================================
        // PROCESSING INDICATOR
        // ============================================
        $table.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $wrapper.addClass('loading');
            } else {
                $wrapper.removeClass('loading');
            }
        });

        // ============================================
        // CUSTOM PAGINATION UPDATE FUNCTION
        // ============================================
        function updateCustomPagination() {
            const info = dt.page.info();
            const customInfo = document.getElementById('datatableInfo' + tableId);
            const customPagination = document.getElementById('customPagination' + tableId);

            // Update info display
            if (customInfo) {
                if (info.recordsTotal === 0) {
                    customInfo.innerHTML = 'Tidak ada data yang tersedia';
                } else {
                    customInfo.innerHTML = `Menampilkan ${info.start + 1} sampai ${info.end} dari ${info.recordsTotal} data`;
                }
            }

            // Update pagination buttons
            if (customPagination) {
                if (info.recordsTotal === 0) {
                    customPagination.innerHTML = '';
                    return;
                }

                let paginationHTML = '';
                const currentPage = info.page + 1;
                const totalPages = info.pages;

                // Button styles
                const themeColor = '{{ $themeColor }}';
                const baseStyle = 'display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; margin: 0 2px; font-size: 14px; font-weight: 500; text-decoration: none; border-radius: 8px; transition: all 0.2s ease-in-out; cursor: pointer; min-width: 40px; min-height: 36px; text-align: center; line-height: 1; box-shadow: 0 1px 3px rgba(0,0,0,0.08);';
                const activeStyle = `${baseStyle} background: ${themeColor}; border: 1px solid ${themeColor}; color: #ffffff; font-weight: 600; box-shadow: 0 3px 10px ${themeColor}40;`;
                const disabledStyle = `${baseStyle} background: #f8f9fa; border: 1px solid #e9ecef; color: #adb5bd; cursor: not-allowed; opacity: 0.6;`;
                const normalStyle = `${baseStyle} background: #ffffff; border: 1px solid #dee2e6; color: #495057;`;

                // Single page
                if (totalPages <= 1) {
                    paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                    paginationHTML += `<button class="pagination-btn active" style="${activeStyle}" data-page="1">1</button>`;
                    paginationHTML += `<button class="pagination-btn next disabled" style="${disabledStyle}">›</button>`;
                } 
                // Multiple pages
                else {
                    // Previous button
                    if (currentPage > 1) {
                        paginationHTML += `<button class="pagination-btn prev" style="${normalStyle}" data-page="${currentPage - 1}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">‹</button>`;
                    } else {
                        paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                    }

                    // Calculate page range
                    const pageWindow = {{ (int) $paginationWindow }};
                    let startPage = Math.max(1, currentPage - pageWindow);
                    let endPage = Math.min(totalPages, currentPage + pageWindow);

                    // First page
                    if (startPage > 1) {
                        paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="1" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">1</button>`;
                        if (startPage > 2) {
                            paginationHTML += `<span class="pagination-btn disabled" style="${disabledStyle}">...</span>`;
                        }
                    }

                    // Page numbers
                    for (let i = startPage; i <= endPage; i++) {
                        if (i === currentPage) {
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

                // Attach click handlers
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

        // ============================================
        // PAGINATION EVENT LISTENERS
        // ============================================
        $table.on('draw.dt', function() {
            updateCustomPagination();
        });

        $table.on('init.dt', function() {
            setTimeout(updateCustomPagination, 100);
        });

        // Initial update
        setTimeout(function() {
            updateCustomPagination();
        }, 200);
        
        @unless($ajax || $serverSide)
        setTimeout(function() {
            updateCustomPagination();
        }, 100);
        @endunless
        
        // ============================================
        // COLUMN FILTERS
        // ============================================
        $('.column-filter').on('keyup change', function() {
            @if($serverSide)
            // For server-side processing, just reload with ajax
            // Custom parameters handled in ajax.data function
            dt.ajax.reload();
            @else
            const columnIndex = $(this).data('column');
            const filterType = $(this).data('type');
            let value = $(this).val();
            
            // Handle date range filter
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
            
            // Handle single date filter
            if (filterType === 'date' && value) {
                const dateObj = new Date(value);
                if (!isNaN(dateObj.getTime())) {
                    const month = (dateObj.getMonth() + 1).toString();
                    const day = dateObj.getDate().toString();
                    const year = dateObj.getFullYear().toString();
                    value = `${month}/${day}/${year}`;
                }
            }
            
            // Apply filter
            if (filterType === 'daterange') {
                dt.column(columnIndex).search(value, true, false).draw();
            } else {
                dt.column(columnIndex).search(value).draw();
            }
            @endif
        });
        
        // Clear all filters
        $('.clear-filters').on('click', function() {
            $('.column-filter').val('');
            @if($serverSide)
            dt.ajax.reload();
            @else
            dt.search('').columns().search('').draw();
            @endif
        });
        
        // ============================================
        // RESPONSIVE ICON TOGGLE
        // ============================================
        @if($responsive)
        // Toggle icon when row is expanded/collapsed
        $table.on('responsive-display', function(e, datatable, row, showHide, update) {
            const $row = $(row.node());
            const $toggle = $row.find('td.dtr-control');
            
            if (showHide) {
                // Row is being expanded - change + to -
                $toggle.addClass('expanded');
            } else {
                // Row is being collapsed - change - to +
                $toggle.removeClass('expanded');
            }
        });
        @endif
        
        // ============================================
        // ADDITIONAL EVENT HANDLERS
        // ============================================
        $table.on('draw.dt', function() {
            // Table redrawn event
        });
        
        $table.on('search.dt order.dt', function() {
            dt.processing(true);
            setTimeout(function() {
                dt.processing(false);
            }, 200);
        });
        
    } catch (e) {
        console.error('[DataTable] Initialization error:', e);
    }
});
</script>
@endpush