<x-app>
    <x-slot:title>Data Perguruan Tinggi</x-slot:title>

    <x-alert />

    <div class="card p-3 rounded">
        @canAccess('manage-perguruan-tinggi', 'update')
            <form action="{{ route('perguruan-tinggi.sync') }}" method="POST" class="mb-3">
                @csrf
                @method('POST')
                <x-button type="submit" class="btn-primary" component_type="loading">
                    <i class="ti ti-refresh me-1"></i> Sinkronisasi Data
                </x-button>
            </form>
        @endcanAccess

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
                ['title' => 'Kode PT', 'data' => 'kode_pt', 'name' => 'kode_pt', 'priority' => 2],
                ['title' => 'Nama PT', 'data' => 'nama_pt', 'name' => 'nama_pt', 'priority' => 3],
                ['title' => 'Alamat PT', 'data' => 'alamat_pt', 'name' => 'alamat_pt', 'priority' => 3],
                ['title' => 'Jenis PT', 'data' => 'jenis_pt', 'name' => 'jenis_pt'],
                ['title' => 'Domisili', 'data' => 'domisili', 'name' => 'domisili'],
                ['title' => 'Provinsi', 'data' => 'provinsi', 'name' => 'provinsi'],
            ];
        @endphp
        
        <x-datatable
            id="tablePerguruanTinggi"
            :ajax="route('perguruan-tinggi.getData')"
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
            const deleteUrl = '{{ url("perguruan-tinggi") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>