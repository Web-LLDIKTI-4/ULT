<x-app>
    <x-slot:title>Platform Layanan Informasi</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'platform-pengaduan.create'" 
            table_id="tablePlatformPengaduan"
            accessName="manage-platform-pengaduan"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tablePlatformPengaduan"
            :data="$platform_pengaduan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Platform', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($platform_pengaduan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_platform }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="platform-pengaduan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-platform-pengaduan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($platform_pengaduan as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('platform-pengaduan.destroy', $item->id) }}" 
            accessName="manage-platform-pengaduan"
        />
    @endforeach
</x-app>
