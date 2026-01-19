<x-app>
    <x-slot:title>Status Tindak Lanjut</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'status-tindaklanjut.create'" 
            table_id="tableStatusTindakLanjut"
            accessName="manage-status-tindaklanjut"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_status_tindaklanjut', 'name' => 'nama_status_tindaklanjut', 'title' => 'Nama Status Tindak Lanjut'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tableStatusTindakLanjut"
            :columns="$columns" 
            :ajax="route('status-tindaklanjut.getData')" 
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
            form.attr('action', '/status-tindaklanjut/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
