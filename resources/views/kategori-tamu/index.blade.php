<x-app>
    <x-slot:title>Kategori Tamu</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'kategori-tamu.create'" 
            table_id="tableKategoriTamu"
            accessName="manage-kategori-tamu"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableKategoriTamu"
            :data="$kategori_tamu"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Kategori', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'style' => 'width: 30px;', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($kategori_tamu as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="kategori-tamu"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-kategori-tamu"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($kategori_tamu as $item)
        <x-modal 
            id="modalDataDelete{{ $item->id }}" 
            action="{{ route('kategori-tamu.destroy', $item->id) }}" 
            :isDelete="true"
            method="DELETE"
        />
    @endforeach
</x-app>
