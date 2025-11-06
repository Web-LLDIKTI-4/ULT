<x-app>
    <x-slot:title>Tujuan Penerima Berkas</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'tujuan-penerima-berkas.create'" 
            table_id="tableTujuanPenerimaBerkas"
            accessName="manage-tujuan-penerima-berkas"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableTujuanPenerimaBerkas"
            :data="$tujuanPenerimaBerkas"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Tujuan Penerima Berkas', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($tujuanPenerimaBerkas as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->tujuan_penerima }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="tujuan-penerima-berkas"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-tujuan-penerima-berkas"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($tujuanPenerimaBerkas as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('tujuan-penerima-berkas.destroy', $item->id) }}" 
            accessName="manage-tujuan-penerima-berkas"
        />
    @endforeach
</x-app>
