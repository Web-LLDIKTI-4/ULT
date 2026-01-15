<x-app>
    <x-slot:title>Kategori Informasi</x-slot:title>

    <x-alert />
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'kategori-informasi.create'" 
            table_id="tableKategoriInformasi"
            accessName="manage-kategori-informasi"
        />

        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama_kategori_informasi', 'name' => 'nama_kategori_informasi', 'title' => 'Nama Kategori Informasi'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="tableKategoriInformasi"
            :columns="$columns"
            :ajax="route('kategori-informasi.getData')"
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
            form.attr('action', '/kategori-informasi/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
