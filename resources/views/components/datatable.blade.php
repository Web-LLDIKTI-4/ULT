@props([
    'id' => 'datatable',
    'data' => null,
    'columns' => [],
    'searching' => false,
    'ordering' => true,
    'paging' => false,
    'info' => false,
    'responsive' => true,
    'language' => [],
    'pageLength' => 10,
    'lengthChange' => false,
    'autoWidth' => false,
    'dom' => 'rt'
])

@php
    $offset = (is_object($data) && method_exists($data, 'currentPage'))
        ? (($data->currentPage() - 1) * $data->perPage())
        : 0;
@endphp

<div class="border overflow-hidden rounded-3 {{ $responsive ? 'table-responsive' : 'table-responsive' }}">
    <table id="{{ $id }}" class="table w-100 datatable-custom" style="width:100%">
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
        </tbody>
    </table>
</div>
<x-paginate-button :data="$data" class="mt-3" />

@push('styles')
<style>
/* DataTable Custom Styling */
.datatable-custom {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.datatable-custom thead th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
    border-bottom: 2px solid #dee2e6;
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

.datatable-custom tbody tr {
    transition: all 0.15s ease-in-out;
}

.datatable-custom tbody tr:hover {
    background-color: #f8f9fa;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.datatable-custom tbody tr:nth-child(even) {
    background-color: #fdfdfd;
}

.datatable-custom tbody tr:nth-child(even):hover {
    background-color: #f8f9fa;
}

/* DataTable Processing Indicator */
.dataTables_processing {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: auto;
    margin: 0;
    z-index: 999;
    text-align: center;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Responsive Controls */
.datatable-custom .dtr-control {
    position: relative;
    cursor: pointer;
}

.datatable-custom .dtr-control:before {
    content: '+';
    display: inline-block;
    color: #007bff;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    border-radius: 14px;
    border: 1px solid #007bff;
    width: 18px;
    height: 18px;
    line-height: 16px;
    transition: all 0.2s ease;
}

.datatable-custom .dtr-control.dtr-expanded:before {
    content: '-';
    background-color: #007bff;
    color: white;
}

/* Responsive Detail Rows */
.datatable-custom .dtr-details {
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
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
    color: #6c757d;
}

.datatable-custom .dtr-details .col-7 {
    padding-left: 8px;
    padding-right: 12px;
    font-size: 13px;
    line-height: 1.4;
    word-wrap: break-word;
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

/* Loading state improvements */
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

        const dtOptions = {
            searching: {{ $searching ? 'true' : 'false' }},
            ordering: {{ $ordering ? 'true' : 'false' }},
            paging: {{ $paging ? 'true' : 'false' }},
            info: {{ $info ? 'true' : 'false' }},
            pageLength: {{ $pageLength }},
            lengthChange: {{ $lengthChange ? 'true' : 'false' }},
            autoWidth: {{ $autoWidth ? 'true' : 'false' }},
            dom: '{{ $dom }}',
            processing: true, // Enable DataTables built-in loading indicator
            language: {
                ...{!! json_encode($language) !!},
                emptyTable: "Data tidak tersedia",
                zeroRecords: "Data tidak ditemukan",
                processing: "Memuat data...", // Custom processing message
                loadingRecords: "Memuat data..."
            }
            @php
                $columnDefs = [];
                foreach($columns as $index => $column) {
                    if (isset($column['orderable']) && $column['orderable'] === false) {
                        $columnDefs[] = '{ "orderable": false, "targets": ' . $index . ' }';
                    }
                    if (isset($column['searchable']) && $column['searchable'] === false) {
                        $columnDefs[] = '{ "searchable": false, "targets": ' . $index . ' }';
                    }
                    if (isset($column['className'])) {
                        $columnDefs[] = '{ "className": "' . $column['className'] . '", "targets": ' . $index . ' }';
                    }
                    if (isset($column['priority'])) {
                        $columnDefs[] = '{ "responsivePriority": ' . (int)$column['priority'] . ', "targets": ' . $index . ' }';
                    }
                }
            @endphp
            @if(!empty($columnDefs))
            ,columnDefs: [ {!! implode(',', $columnDefs) !!} ]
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
                            '<div class="row mb-2 text-sm">' +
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
            targets: -1 // Target kolom terakhir
        });
        @endif

        try {
            const dt = $table.DataTable(dtOptions);
        } catch (e) {
            console.error('DataTable initialization error:', e);
        }
    });
</script>
@endpush
