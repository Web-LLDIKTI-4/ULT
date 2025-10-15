@props(['tableId', 'mappingData' => [], 'exportUrl' => null, 'class' => ''])

<div class="dropdown">
    <x-button class="btn-success dropdown-toggle {{ $class }}" type="button" data-bs-toggle="dropdown">
        <i class="ti ti-file-export"></i> Export
    </x-button>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="exportCurrentData()">
                <i class="ti ti-filter"></i>
                Export data Sekarang
                <small class="text-muted d-block">Export data yang sedang difilter</small>
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="exportAllData()">
                <i class="ti ti-download"></i>
                Export Semua Data
                <small class="text-muted d-block">Export semua data</small>
            </a>
        </li>
    </ul>
</div>

@push('scripts')
<!-- Simple Export Manager -->
<script src="{{ asset('js/simple-export-manager.js') }}"></script>

<script>
    // Set up global data mappings for filters dynamically
    @foreach($mappingData as $key => $data)
        @php
            $collection = collect($data['collection'] ?? []);
            $keyField = $data['keyField'] ?? 'id';
            $nameField = $data['nameField'] ?? 'name';
            $paramName = $data['paramName'] ?? $key;
        @endphp
        window.{{ $key }}Mapping = @json($collection->pluck($keyField, $nameField)->toArray());
        window.{{ $key }}ParamName = '{{ $paramName }}';
    @endforeach
    
    let exportManager;
    $(document).ready(function() {
        exportManager = initExport('{{ $tableId }}', '{{ $exportUrl ?: url()->current() . "/export" }}');
    });

    function exportCurrentData() { exportManager?.exportFiltered(); }
    function exportAllData() { exportManager?.exportAll(); }
</script>
@endpush
