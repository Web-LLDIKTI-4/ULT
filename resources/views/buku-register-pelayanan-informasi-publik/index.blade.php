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
            :template="'template_buku-register-pelayanan-informasi-publik.xlsx'"
            :export_route="'buku-register-pelayanan-informasi-publik.export'"
            table_id="bukuRegisterPelayananInformasiPublikTable"
            accessName="manage-buku-register-pelayanan-informasi-publik"
        />
        
        {{-- Datatable --}}
        <x-datatable 
            id="bukuRegisterPelayananInformasiPublikTable"
            :data="$data"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nomor Register', 'priority' => 1],
                ['title' => 'Nama Pemohon', 'priority' => 2],
                ['title' => 'Asal Pemohon'],
                ['title' => 'Kontak Pemohon'],
                ['title' => 'Kategori Informasi'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($data as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor_register }}</td>
                        <td>{{ $item->nama_pemohon }}</td>
                        <td>{{ $item->asal_pemohon }}</td>
                        <td class="text-start">{{ $item->kontak_pemohon }}</td>
                        <td>{{ $item->kategori_informasi->nama_kategori_informasi ?? '-' }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="buku-register-pelayanan-informasi-publik"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-buku-register-pelayanan-informasi-publik"
                            /> 
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    <!-- Modal Array -->
    @foreach ($data as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('buku-register-pelayanan-informasi-publik.destroy', $item->id) }}" 
            accessName="manage-buku-register-pelayanan-informasi-publik" />
    @endforeach
</x-app>
