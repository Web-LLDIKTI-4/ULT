<x-app>
    <x-slot:title>Penanggung Jawab Kegiatan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'penanggung-jawab-kegiatan.create'" 
            table_id="tablePenanggungJawabKegiatan"
            accessName="manage-penanggung-jawab-kegiatan"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_pj', 'name' => 'nama_pj', 'title' => 'Nama Penanggung Jawab Kegiatan'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tablePenanggungJawabKegiatan"
            :columns="$columns" 
            :ajax="route('penanggung-jawab-kegiatan.getData')" 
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
            form.attr('action', '/penanggung-jawab-kegiatan/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
