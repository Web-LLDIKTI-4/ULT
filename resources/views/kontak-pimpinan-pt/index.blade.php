<x-app>
    <x-slot:title>Data Kontak Pimpinan PT</x-slot:title>

    <x-alert />

    <div class="card p-3 rounded">
        <x-header-button-data 
            :is_import="true"
            :import_route="'kontak-pimpinan-pt.import'"
            :create_route="'kontak-pimpinan-pt.create'"
            accept=".xlsx"
            table_id="tableKontakPimpinanPT"
            template="template-kontak-pimpinan-pt.xlsx"
            accessName="manage-kontak-pimpinan-pt"
        />

        {{-- Datatables Server-Side dengan Yajra --}}
        @php
            $columns = [
                [
                    'title' => 'No', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Nama PT', 'data' => 'nama_pt','name' => 'nama_pt', 'priority' => 2],
                ['title' => 'Nama Pimpinan', 'data' => 'nama_pimpinan', 'name' => 'nama_pimpinan', 'priority' => 3],
                ['title' => 'Kontak', 'data' => 'kontak', 'name' => 'kontak'],
                ['title' => 'Kontak (PIC / Humas PT)', 'data' => 'kontak_humas_pic', 'name' => 'kontak_humas_pic'],
                ['title' => 'Sudah Digroup', 'data' => 'sudah_di_group', 'name' => 'sudah_di_group', 'className' => 'text-center'],
                ['title' => 'Status Update', 'data' => 'status_update', 'name' => 'status_update'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
            ];
        @endphp
        
        <x-datatable
            id="tableKontakPimpinanPT"
            :ajax="route('kontak-pimpinan-pt.getData')"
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

    {{-- Single Modal Delete --}}
    <x-modal
        id="modalDataDelete" 
        :isDelete="true"
        action="" 
        method="DELETE"
    />

    {{-- Define modal functions in inline script to ensure they're available immediately --}}
    <script>
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("kontak-pimpinan-pt") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>