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
        <x-datatable 
            id="tableKategoriInformasi"
            :data="$kategori_informasi"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Kategori Informasi', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($kategori_informasi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_kategori_informasi }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="kategori-informasi"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-kategori-informasi"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- All Modals Outside Table (For Responsive DataTables) --}}
    @foreach ($kategori_informasi as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('kategori-informasi.destroy', $item->id) }}" 
            accessName="manage-kategori-informasi"
        />
    @endforeach
</x-app>
