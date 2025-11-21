<x-app>
    <x-slot:title>Panduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :is_import="false"
            :is_export="false"
            :create_route="'panduan.create'" 
            :import_route="'panduan.import'"
            :title="'Import Data Panduan'"
            :accept="'.xlsx,.csv'"
            :label="'Pilih file Excel/CSV'"
            :template="'template_panduan.xlsx'"
            :export_route="'panduan.export'"
            table_id="panduanTable"
            accessName="manage-panduan"
        />
        
        {{-- Datatable --}}
        <x-datatable 
            id="panduanTable"
            :data="$panduan" 
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Judul Panduan', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true" 
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($panduan as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration  }}
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>
                            @if (auth()->user()->roleid != 1)
                                <x-button 
                                    type="button" 
                                    class="btn-info d-block mx-auto" 
                                    onclick="window.location.href='{{ route('panduan.show', $item->id) }}'"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Lihat Detail Panduan"
                                >
                                    <i class="ti ti-eye"></i>
                                </x-button>
                            @else 
                                <x-button-control-data 
                                    :item="$item"
                                    prefixRoute="panduan"
                                    modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                    accessName="manage-panduan"
                                />
                            @endif
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($panduan as $item)
        <x-modal 
            id="modalDataDelete{{ $item->id }}" 
            action="{{ route('panduan.destroy', $item->id) }}" 
            :isDelete="true"
            method="DELETE"
        />
    @endforeach
</x-app>
