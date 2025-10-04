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

<div class="{{ $responsive ? 'table-responsive' : 'table-responsive' }}">
    <table id="{{ $id }}" class="table w-100" style="width:100%">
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
                            <td class="{{ $column['class'] ?? '' }}">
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

    <x-paginate-button :data="$data" class="mt-3" />
</div>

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
                target: -1, // Target kolom terakhir (kolom baru di kanan)
                renderer: function(api, rowIdx, columns) {
                    const data = columns.map(function(col, i) {
                        return col.hidden 
                            ? '<div class="row mb-2"><div class="col-4 fw-semibold">' + col.title + '</div><div class="col">:</div><div class="col-7">' + col.data + '</div></div>'
                            : '';
                    }).join('');
                    
                    return data 
                        ? '<div class="container-fluid py-3">' + data + '</div>'
                        : false;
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
