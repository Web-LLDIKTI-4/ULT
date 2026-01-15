<x-app>
    <x-slot:title>Akses Route Tersedia</x-slot:title>

    <div class="card p-3 rounded">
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
                ['title' => 'Hak Akses', 'data' => 'permission_name', 'name' => 'permission_name', 'priority' => 2, 'defaultContent' => ''],
            ];
        @endphp
        
        <x-datatable
            id="tablePermissions"
            :ajax="route('permissions.getData')"
            :server-side="true"
            pageLength="10"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>
</x-app>
