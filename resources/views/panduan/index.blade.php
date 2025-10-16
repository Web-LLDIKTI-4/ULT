<x-app>
    <x-slot:title>Panduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'panduan.create'" 
            :import_route="'panduan.import'"
            :title="'Import Data Panduan'"
            :accept="'.xlsx,.xls,.csv'"
            :label="'Pilih file Excel/CSV'"
            :template="'template_panduan.xlsx'"
            :template_zip="'template_panduan.zip'"
            :export_route="'panduan.export'"
            table_id="panduanTable"
            :role_akses="[1]"
            :can_create="[1]"
            :is_import_export="true"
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
                            <div class="d-flex gap-3 justify-content-start justify-content-md-center align-items-center">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('panduan.detail', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>

                                @if (auth()->user()->roles->id === 1)
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('panduan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        class="btn-danger"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($panduan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('panduan.destroy', $item->id) }}" />
    @endforeach
</x-app>
