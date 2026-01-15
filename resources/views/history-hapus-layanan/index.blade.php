<x-app>
    <x-slot:title>History Penghapusan Layanan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'history-hapus-layanan.create'" 
            table_id="tableHistory"
            accessName="manage-history-hapus-layanan"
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
                ['title' => 'Nama Operator', 'data' => 'nama_operator', 'name' => 'user.name', 'priority' => 2, 'defaultContent' => '-'],
                ['title' => 'Layanan', 'data' => 'layanan', 'name' => 'layanan', 'priority' => 3, 'defaultContent' => ''],
                ['title' => 'Klasifikasi Layanan', 'data' => 'klasifikasi_layanan', 'name' => 'klasifikasi_layanan', 'defaultContent' => ''],
                ['title' => 'Tanggal Layanan', 'data' => 'tanggal_layanan', 'name' => 'tanggal_layanan', 'defaultContent' => ''],
                ['title' => 'Nama Pengusul', 'data' => 'nama', 'name' => 'nama', 'defaultContent' => ''],
                ['title' => 'Tanggal Hapus', 'data' => 'tanggal_hapus', 'name' => 'tanggal_hapus', 'defaultContent' => ''],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="tableHistory"
            :ajax="route('history-hapus-layanan.getData')"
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
            const deleteUrl = '{{ url("history-hapus-layanan") }}/' + id;
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>
