<x-app>
    <x-slot:title>Jenis Layanan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'jenis-layanan.create'" 
            table_id="tableJenisLayanan"
            accessName="manage-jenis-layanan"
        />
        
        {{-- Datatable --}}
        <x-datatable 
            id="tableJenisLayanan"
            :data="$jenis_layanan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Jenis Layanan', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($jenis_layanan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_layanan }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="jenis-layanan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-jenis-layanan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
    {{-- Modal Array --}}
    @foreach ($jenis_layanan as $item)
        <x-modal 
            id="modalDataDelete{{ $item->id }}" 
            action="{{ route('jenis-layanan.destroy', $item->id) }}" 
            :isDelete="true"
            method="DELETE"
        />
    @endforeach
</x-app>
