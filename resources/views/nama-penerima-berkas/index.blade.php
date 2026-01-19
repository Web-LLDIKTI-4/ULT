<x-app>
    <x-slot:title>Nama Penerima Berkas</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'nama-penerima-berkas.create'" 
            table_id="tableNamaPenerimaBerkas"
            accessName="manage-nama-penerima-berkas"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_penerima', 'name' => 'nama_penerima', 'title' => 'Nama Penerima Berkas'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tableNamaPenerimaBerkas"
            :columns="$columns" 
            :ajax="route('nama-penerima-berkas.getData')" 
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
            form.attr('action', '/nama-penerima-berkas/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
