<x-app>
    <x-slot:title>Panduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :is_import="false"
            :is_export="false"
            :create_route="'panduan.create'" 
            :import_route="'panduan.import'"
            :title="'Import Data Panduan'"
            :accept="'.xlsx,.csv'"
            :label="'Pilih file Excel/CSV'"
            :template="'template_panduan.xlsx'"
            :export_route="'panduan.export'"
            table_id="panduanTable"
            accessName="manage-panduan"
        />
        
        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'judul', 'name' => 'judul', 'title' => 'Judul Panduan'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="panduanTable"
            :columns="$columns" 
            :ajax="route('panduan.getData')" 
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>

    {{-- Single Modal --}}
    <x-modal 
        id="modalDataDelete" 
        action="" 
        :isDelete="true"
        method="DELETE"
    />

    <script>
        function showDeleteModal(id) {
            const modal = $('#modalDataDelete');
            const form = modal.find('form');
            form.attr('action', '/panduan/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
