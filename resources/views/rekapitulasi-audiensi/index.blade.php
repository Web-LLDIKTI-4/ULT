<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            title="Import Rekapitulasi Audiensi"
            :is_import="true"
            :is_export="true"
            accept=".xlsx"
            :create_route="'rekapitulasi-audiensi.create'"
            :import_route="'rekapitulasi-audiensi.import'" 
            :export_route="'rekapitulasi-audiensi.export'" 
            :template="'template_audiensi.xlsx'"
            table_id="rekapitulasiAudiensiTable"
            accessName="manage-rekapitulasi-audiensi"
        />

        <!-- Datatable -->
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_tamu', 'name' => 'nama_tamu', 'title' => 'Nama Tamu'],
                ['data' => 'asal_tamu', 'name' => 'asal_tamu', 'title' => 'Asal Tamu'],
                ['data' => 'kontak', 'name' => 'kontak', 'title' => 'Kontak Tamu'],
                ['data' => 'formatted_date', 'name' => 'tanggal_audiensi', 'title' => 'Tanggal Audiensi'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable
            id="rekapitulasiAudiensiTable"
            :columns="$columns"
            :ajax="route('rekapitulasi-audiensi.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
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
            form.attr('action', '/rekapitulasi-audiensi/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
