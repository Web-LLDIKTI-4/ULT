<x-app>
    <x-slot:title>Data Notulensi Rapat</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'notulensi-rapat.create'" 
            table_id="tableNotulensiRapat"
            accessName="manage-notulensi-rapat"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_rapat', 'name' => 'nama_rapat', 'title' => 'Nama Rapat'],
                ['data' => 'nama_pemimpin_rapat', 'name' => 'nama_pemimpin_rapat', 'title' => 'Pemimpin Rapat'],
                ['data' => 'tanggal_rapat', 'name' => 'tanggal_rapat', 'title' => 'Tanggal Rapat', 'className' => 'text-center'],
                ['data' => 'waktu_rapat', 'name' => 'waktu_rapat', 'title' => 'Waktu Rapat', 'className' => 'text-center'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tableNotulensiRapat"
            :columns="$columns" 
            :ajax="route('notulensi-rapat.getData')" 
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
            form.attr('action', '/notulensi-rapat/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
