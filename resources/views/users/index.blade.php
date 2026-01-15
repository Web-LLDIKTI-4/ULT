<x-app>
    <x-slot:title>Data Pengguna</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'users.create'" 
            table_id="tableUsers"
            accessName="manage-users"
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
                ['title' => 'Nama Pengguna', 'data' => 'name', 'name' => 'name', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Username', 'data' => 'username', 'name' => 'username', 'priority' => 3, 'defaultContent' => ''],
                ['title' => 'Role', 'data' => 'role', 'name' => 'roles.jenis_role', 'defaultContent' => '-'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="tableUsers"
            :ajax="route('users.getData')"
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
        cancelButtonText="Batal"
        confirmButtonText="Hapus"
    />

    {{-- Define modal functions in inline script to ensure they're available immediately --}}
    <script>
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("users") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>
