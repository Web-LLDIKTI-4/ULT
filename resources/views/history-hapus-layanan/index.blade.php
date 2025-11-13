<x-app>
    <x-slot:title>History Penghapusan Layanan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'history-hapus-layanan.create'" 
            table_id="tableHistory"
            accessName="manage-history-hapus-layanan"
        />
        
        {{-- Datatable --}}
        <x-datatable 
            id="tableHistory"
            :data="$history"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Operator', 'priority' => 1],
                ['title' => 'Layanan', 'priority' => 2],
                ['title' => 'Klasifikasi Layanan'],
                ['title' => 'Tanggal Layanan'],
                ['title' => 'Nama Pengusul'],
                ['title' => 'Tanggal Hapus'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($history as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->layanan }}</td>
                        <td>{{ $item->klasifikasi_layanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_layanan)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_hapus)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="history-hapus-layanan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-history-hapus-layanan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($history as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('history-hapus-layanan.destroy', $item->id) }}" 
            accessName="manage-history-hapus-layanan"
        />
    @endforeach
</x-app>
