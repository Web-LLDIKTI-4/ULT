<x-app>
    <x-slot:title>PIC Tim Kerja</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'tim-kerja.create'" 
            table_id="tableTimKerja"
            accessName="manage-tim-kerja"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="tableTimKerja"
            :data="$tim_kerja"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Tim', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($tim_kerja as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_tim }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="tim-kerja"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-tim-kerja"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($tim_kerja as $item)
        <x-modal 
            id="modalDataDelete{{ $item->id }}"  
            :isDelete="true"
            action="{{ route('tim-kerja.destroy', $item->id) }}" 
            method="DELETE" />
    @endforeach
</x-app>
