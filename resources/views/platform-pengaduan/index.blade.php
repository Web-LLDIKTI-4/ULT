<x-app>
    <x-slot:title>Platform Layanan Informasi</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'platform-pengaduan.create'" 
            table_id="tablePlatformPengaduan"
            accessName="manage-platform-pengaduan"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_platform', 'name' => 'nama_platform', 'title' => 'Nama Platform'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tablePlatformPengaduan"
            :columns="$columns" 
            :ajax="route('platform-pengaduan.getData')" 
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
            form.attr('action', '/platform-pengaduan/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
