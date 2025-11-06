<x-app>
    <x-slot:title>Penanggung Jawab Kegiatan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'penanggung-jawab-kegiatan.create'" 
            table_id="tablePenanggungJawabKegiatan"
            accessName="manage-penanggung-jawab-kegiatan"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tablePenanggungJawabKegiatan"
            :data="$pj_kegiatan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Penanggung Jawab Kegiatan', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($pj_kegiatan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_pj }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="penanggung-jawab-kegiatan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-penanggung-jawab-kegiatan"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($pj_kegiatan as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('penanggung-jawab-kegiatan.destroy', $item->id) }}" 
            accessName="manage-penanggung-jawab-kegiatan"
        />
    @endforeach
</x-app>
