<x-app>
    <x-slot:title>Jadwal Kegiatan LLDIKTI</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <x-button 
                type="button" 
                class="btn-primary" 
                onclick="window.location.href='{{ route('jadwal-kegiatan.tampil') }}'"
            >
                <i class="ti ti-table"></i> Tampilkan Versi Tabel
            </x-button>
            <x-button 
                type="button" 
                class="btn-primary" 
                onclick="window.location.href='{{ route('jadwal-kegiatan.index') }}'"
            >
                <i class="ti ti-calendar"></i> Lihat Versi Kalendar
            </x-button>
        </div>
        
        <x-header-button-data 
            :create_route="'jadwal-kegiatan.create'" 
            table_id="jadwalKegiatanTable"
            accessName="manage-jadwal-kegiatan"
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
                ['title' => 'PJ Kegiatan', 'data' => 'pj_kegiatan', 'name' => 'pj_kegiatan.nama_pj', 'priority' => 3, 'defaultContent' => '-'],
                ['title' => 'Lokasi', 'data' => 'lokasi', 'name' => 'lokasi', 'defaultContent' => ''],
                ['title' => 'Tanggal', 'data' => 'tanggal', 'name' => 'tanggal', 'defaultContent' => ''],
                ['title' => 'Keterangan', 'data' => 'keterangan', 'name' => 'keterangan', 'defaultContent' => '-'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="jadwalKegiatanTable"
            :ajax="route('jadwal-kegiatan.getData')"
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
            const deleteUrl = '{{ url("jadwal-kegiatan") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>
</x-app>
