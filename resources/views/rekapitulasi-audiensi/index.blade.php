<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'rekapitulasi-audiensi.create'"
            :import_route="'rekapitulasi-audiensi.import'" 
            :export_route="'rekapitulasi-audiensi.export'" 
            :template="'template_rekapitulasi-audiensi.xlsx'"
            table_id="rekapitulasiAudiensiTable"
            :role_akses="[2]"
            :can_create="[2]"
        />

        <!-- Datatable -->
        <x-datatable
            id="rekapitulasiAudiensiTable"
            :data="$rekap"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Tamu', 'priority' => 1],
                ['title' => 'Asal Tamu', 'priority' => 2],
                ['title' => 'Kontak Tamu'],
                ['title' => 'Tanggal Audiensi'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($rekap as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_tamu }}</td>
                        <td>{{ $item->asal_tamu }}</td>
                        <td class="text-start">{{ $item->kontak }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_audiensi)->translatedFormat('d F Y') }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('rekapitulasi-audiensi.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (in_array(auth()->user()->roleid, [2]))
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('rekapitulasi-audiensi.edit', $item->id) }}'">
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
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
    @foreach ($rekap as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('rekapitulasi-audiensi.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>
