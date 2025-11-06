<x-app>
    <x-slot:title>Klasifikasi Layanan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'klasifikasi-layanan.create'" 
            table_id="tableKlasifikasiLayanan"
            accessName="manage-klasifikasi-layanan"
        />
        
        {{-- Datatable --}}
        <x-datatable 
            id="tableKlasifikasiLayanan"
            :data="$klasifikasi_layanan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Klasifikasi', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($klasifikasi_layanan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_klasifikasi }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="klasifikasi-layanan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-klasifikasi-layanan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($klasifikasi_layanan as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('klasifikasi-layanan.destroy', $item->id) }}" 
            accessName="manage-klasifikasi-layanan"
        />
    @endforeach
</x-app>
