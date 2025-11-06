<x-app>
    <x-slot:title>Nama Penerima Berkas</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'nama-penerima-berkas.create'" 
            table_id="tableNamaPenerimaBerkas"
            accessName="manage-nama-penerima-berkas"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableNamaPenerimaBerkas"
            :data="$namaPenerimaBerkas"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Penerima Berkas', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($namaPenerimaBerkas as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_penerima }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="nama-penerima-berkas"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-nama-penerima-berkas"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- All Modals Outside Table (For Responsive DataTables) --}}
    @foreach ($namaPenerimaBerkas as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('nama-penerima-berkas.destroy', $item->id) }}" 
            accessName="manage-nama-penerima-berkas"
        />
    @endforeach
</x-app>
