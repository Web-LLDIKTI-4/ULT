<x-app>
    <x-slot:title>Log Aktivitas Pengguna</x-slot:title>

    <x-alert />

    <div class="card p-3">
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
                ['title' => 'Nama Pengguna', 'data' => 'nama_pengguna', 'name' => 'user.name', 'priority' => 2, 'defaultContent' => '-'],
                ['title' => 'Aktivitas', 'data' => 'aktivitas', 'name' => 'aktivitas', 'priority' => 3, 'defaultContent' => '-'],
                ['title' => 'IP Address', 'data' => 'ip_address', 'name' => 'ip_address', 'defaultContent' => '-', 'className' => 'text-center'],
                ['title' => 'Lokasi', 'data' => 'lokasi', 'name' => 'lokasi', 'defaultContent' => '-', 'className' => 'text-center'],
                ['title' => 'Waktu', 'data' => 'waktu', 'name' => 'created_at', 'defaultContent' => '-', 'className' => 'text-center'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
            ];
        @endphp
        
        <x-datatable
            id="tableLogPengguna"
            :ajax="route('log-pengguna.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :page-length="10"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>
</x-app>
