<x-app>
    <x-slot:title>Tim Kerja</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'tim-kerja.create'" 
            table_id="tableTimKerja"
            :role_akses="[1]"
            :can_create="[1]"
            :is_import_export="false"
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
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('tim-kerja.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>

                                @if ($item->id > 5)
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
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($tim_kerja as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('tim-kerja.destroy', $item->id) }}" />
    @endforeach
</x-app>
