<x-app>
    <x-slot:title>Status Layanan Informasi</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'status-pengaduan.create'" 
            table_id="tableStatusPengaduan"
            accessName="manage-status-pengaduan"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableStatusPengaduan"
            :data="$status_pengaduan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Status Pengaduan', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($status_pengaduan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_status_pengaduan }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="status-pengaduan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-status-pengaduan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($status_pengaduan as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('status-pengaduan.destroy', $item->id) }}" 
            accessName="manage-status-pengaduan"
        />
    @endforeach
</x-app>
