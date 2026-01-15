<x-app>
    <x-slot:title>Data Buku Register Pelayanan Informasi Publik</x-slot:title>

    <x-alert />
    @if(isset($import_errors) && count($import_errors))
        <div class="alert alert-danger">
            <ul>
                @foreach($import_errors as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card p-3">
        <x-header-button-data 
            title="Buku Register Pelayanan Informasi Publik"
            :is_import="true"
            :is_export="true"
            :create_route="'buku-register-pelayanan-informasi-publik.create'" 
            :import_route="'buku-register-pelayanan-informasi-publik.import'" 
            accept=".xlsx"
            :template="'template-buku-register.xlsx'"
            :export_route="'buku-register-pelayanan-informasi-publik.export'"
            table_id="bukuRegisterPelayananInformasiPublikTable"
            accessName="manage-buku-register-pelayanan-informasi-publik"
        />
        
        {{-- Datatable --}}
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nomor_register', 'name' => 'nomor_register', 'title' => 'Nomor Register'],
                ['data' => 'nama_pemohon', 'name' => 'nama_pemohon', 'title' => 'Nama Pemohon'],
                ['data' => 'asal_pemohon', 'name' => 'asal_pemohon', 'title' => 'Asal Pemohon'],
                ['data' => 'kontak_pemohon', 'name' => 'kontak_pemohon', 'title' => 'Kontak Pemohon'],
                ['data' => 'kategori', 'name' => 'kategori_informasi.nama_kategori_informasi', 'title' => 'Kategori Informasi'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable 
            id="bukuRegisterPelayananInformasiPublikTable"
            :columns="$columns"
            :ajax="route('buku-register-pelayanan-informasi-publik.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            :ordering="true"
            :responsive="true"
        />
    </div>

    <!-- Single Modal -->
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
            form.attr('action', '/buku-register-pelayanan-informasi-publik/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
