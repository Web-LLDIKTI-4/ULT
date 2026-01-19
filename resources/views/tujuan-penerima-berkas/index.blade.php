<x-app>
    <x-slot:title>Tujuan Penerima Berkas</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'tujuan-penerima-berkas.create'" 
            table_id="tableTujuanPenerimaBerkas"
            accessName="manage-tujuan-penerima-berkas"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'tujuan_penerima', 'name' => 'tujuan_penerima', 'title' => 'Tujuan Penerima Berkas'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tableTujuanPenerimaBerkas"
            :columns="$columns" 
            :ajax="route('tujuan-penerima-berkas.getData')" 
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
            form.attr('action', '/tujuan-penerima-berkas/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
