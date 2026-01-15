<x-app>
    <x-slot:title>Jadwal Kegiatan Pimpinan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            title="Import Jadwal Kegiatan Pimpinan"
            :is_import="true"
            :is_export="true"
            template="template-jadwal-kegiatan-pimpinan.xlsx"
            :create_route="'jadwal-kegiatan-pimpinan.create'" 
            :import_route="'jadwal-kegiatan-pimpinan.import'"
            :export_route="'jadwal-kegiatan-pimpinan.export'"
            table_id="jadwalKegiatanPimpinanTable"
            accessName="manage-jadwal-kegiatan-pimpinan"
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
                ['title' => 'Nama Kegiatan', 'data' => 'nama_kegiatan', 'name' => 'nama_kegiatan', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Tanggal Mulai', 'data' => 'tanggal_mulai_acara', 'name' => 'tanggal_mulai_acara', 'priority' => 3, 'defaultContent' => '-'],
                ['title' => 'Tanggal Selesai', 'data' => 'tanggal_selesai_acara', 'name' => 'tanggal_selesai_acara', 'defaultContent' => '-'],
                ['title' => 'Tempat Kegiatan', 'data' => 'tempat_kegiatan', 'name' => 'tempat_kegiatan', 'defaultContent' => ''],
                ['title' => 'Keterangan', 'data' => 'keterangan', 'name' => 'keterangan', 'defaultContent' => '-'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="jadwalKegiatanPimpinanTable"
            :ajax="route('jadwal-kegiatan-pimpinan.getData')"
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
            const deleteUrl = '{{ url("jadwal-kegiatan-pimpinan") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>
