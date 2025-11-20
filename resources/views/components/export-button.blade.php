@props(['tableId', 'mappingData' => [], 'exportUrl' => null, 'class' => ''])

<x-button class="btn-success {{ $class }}" type="button" onclick="exportData()">
    <i class="ti ti-file-export"></i> Export
</x-button>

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

    function exportData() { exportManager?.exportWithFilters(); }
</script>
@endpush
