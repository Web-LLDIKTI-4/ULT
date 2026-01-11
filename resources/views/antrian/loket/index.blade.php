<x-app>
    <x-slot:title>Loket</x-slot:title>

    <x-alert />
    
    @if(env('SYNC_TO_PRODUCTION', false))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-start mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="ti ti-cloud-check me-2 fs-4"></i>
            <div>
                <strong>Sync Production Aktif</strong>
                <p class="mb-0 small">Semua perubahan antrian otomatis tersinkronisasi ke database production</p>
            </div>
        </div>
        <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
    </div>
    @endif

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'antrian.loket.create'" 
            table_id="loketTable"
            accessName="manage-antrian"
        />

        {{-- Datatables Server-Side dengan Yajra --}}
        @php
            $columns = [
                [
                    'title' => 'No.', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Nama Loket', 'data' => 'name', 'name' => 'name', 'priority' => 1, 'defaultContent' => ''],
                ['title' => 'Nama Penerima', 'data' => 'user_name', 'name' => 'user_name', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Nomor Antrian Saat Ini', 'data' => 'current_queue', 'name' => 'current_queue', 'orderable' => false, 'searchable' => false, 'defaultContent' => ''],
                ['title' => 'Status', 'data' => 'status_display', 'name' => 'status_display', 'orderable' => false, 'searchable' => false, 'className' => 'text-center', 'defaultContent' => ''],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="loketTable"
            :ajax="route('antrian.loket.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="false"
            :responsive="true"
        />
    </div>

    <!-- Modal Delete (Single Modal untuk Server-Side) -->
    <x-modal 
        id="modalDataDelete" 
        action="" 
        :isDelete="true"
        method="DELETE"
    />

    {{-- Define modal functions in inline script --}}
    <script>
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("antrian/loket") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>
