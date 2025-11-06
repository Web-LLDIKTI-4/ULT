<x-app>
    <x-slot:title>Status Tindak Lanjut</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'status-tindaklanjut.create'" 
            table_id="tableStatusTindakLanjut"
            accessName="manage-status-tindaklanjut"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableStatusTindakLanjut"
            :data="$status_tindak_lanjut"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Status Tindak Lanjut', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($status_tindak_lanjut as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_status_tindaklanjut }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="status-tindaklanjut"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-status-tindaklanjut"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($status_tindak_lanjut as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('status-tindak-lanjut.destroy', $item->id) }}" 
            accessName="manage-status-tindaklanjut"
        />
    @endforeach
</x-app>
