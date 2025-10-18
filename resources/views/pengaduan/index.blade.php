<x-app>
    <x-slot:title>Data Pengaduan</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            table_id="pengaduanTable"   
            create_route="pengaduan.create" 
            import_route="pengaduan.import"
            title="Import Data Pengaduan"
            accept=".xlsx,.xls,.csv,.zip"
            label="Pilih file Excel/CSV/ZIP" 
            template="template_pengaduan.xlsx" 
            template_zip="template_pengaduan.zip" 
            export_route="pengaduan.export" 
            :mappingData="[
                'platform' => [
                    'collection' => $platform_pengaduan,
                    'value_field' => 'nama_platform',
                    'display_field' => 'nama_platform'
                ],
                'status' => [
                    'collection' => $status_pengaduan,
                    'value_field' => 'nama_status_pengaduan',
                    'display_field' => 'nama_status_pengaduan'
                ]
            ]"
            :role_akses="[3]"
            :can_create="[3]"
            :is_import_export="true"
        />

        <!-- Datatable -->
        <x-datatable 
            id="pengaduanTable"
            :data="$pengaduan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 5, 
                    'label' => 'Status Pengaduan', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Status Pengaduan',
                    'options' => collect($status_pengaduan)->mapWithKeys(function($item) {
                        return [$item->nama_status_pengaduan => ['display' => $item->nama_status_pengaduan]];
                    })->toArray()
                ],
                [
                    'column' => 4, 
                    'label' => 'Platform Pengaduan', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Platform Pengaduan',
                    'options' => collect($platform_pengaduan)->mapWithKeys(function($item) {
                        return [$item->nama_platform => ['display' => $item->nama_platform]];
                    })->toArray()
                ]
            ]"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Identitas Pelapor', 'priority' => 1],
                ['title' => 'Asal / Nama Instansi / Nama PT', 'priority' => 2],
                ['title' => 'Tanggal Pengaduan'],
                ['title' => 'Platform Pengaduan'],
                ['title' => 'Status'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($pengaduan as $index => $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->identitas_pelapor }}</td>
                        <td>{{ $item->nama_instansi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }} WIB</td>
                        <td>{{ $item->platform_pengaduan->nama_platform ?? '' }}</td>
                        <td class="text-center">
                            @if($item->statuspengaduanid == 1)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-danger">Tutup</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-start justify-content-md-center">
                                <button type="button" class="btn btn-info btn-sm" onclick="window.location.href='{{ route('pengaduan.show', $item->id) }}'" title="Lihat Detail">
                                    <i class="ti ti-eye"></i>
                                </button>
                                @if (in_array(auth()->user()->roles->id, [3, 7]))
                                    <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='{{ route('pengaduan.edit', $item->id) }}'" title="Edit">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalDeleteData{{ $item->id }}" title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
    
    <!-- Modal Array -->
    @foreach ($pengaduan as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('pengaduan.destroy', $item->id) }}" />
    @endforeach

</x-app>
