<x-app>
    <x-slot:title>Data Layanan Informasi</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :is_import="true"
            :is_export="true"
            create_route="pengaduan.create" 
            import_route="pengaduan.import"
            title="Import Data Layanan Informasi"
            accept=".xlsx,.zip"
            label="Pilih file Excel/ZIP" 
            template="template_layanan-informasi-publik.xlsx" 
            template_zip="template_layanan-informasi-publik.zip" 
            table_id="pengaduanTable"   
            export_route="pengaduan.export" 
            :mapping_data="[
                'platform' => [
                    'collection' => $platform_pengaduan,
                    'keyField' => 'id',
                    'nameField' => 'nama_platform',
                    'paramName' => 'platformid'
                ],
                'status' => [
                    'collection' => $status_pengaduan,
                    'keyField' => 'id',
                    'nameField' => 'nama_status_pengaduan',
                    'paramName' => 'statuspengaduanid'
                ],
                'klasifikasi' => [
                    'collection' => $klasifikasi_layanan,
                    'keyField' => 'id',
                    'nameField' => 'nama_klasifikasi',
                    'paramName' => 'klasifikasilayananid'
                ]
            ]"
            accessName="manage-pengaduan"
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
                    'column' => 6, 
                    'label' => 'Status Layanan Informasi', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Status Layanan Informasi',
                    'options' => collect($status_pengaduan)->mapWithKeys(function($item) {
                        return [$item->nama_status_pengaduan => ['display' => $item->nama_status_pengaduan]];
                    })->toArray()
                ],
                [
                    'column' => 4, 
                    'label' => 'Platform Layanan Informasi', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Platform Layanan Informasi',
                    'options' => collect($platform_pengaduan)->mapWithKeys(function($item) {
                        return [$item->nama_platform => ['display' => $item->nama_platform]];
                    })->toArray()
                ],
                [
                    'column' => 5, 
                    'label' => 'Klasifikasi Layanan', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Klasifikasi Layanan',
                    'options' => collect($klasifikasi_layanan)->mapWithKeys(function($item) {
                        return [$item->nama_klasifikasi => ['display' => $item->nama_klasifikasi]];
                    })->toArray()
                ]
            ]"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Identitas Pelapor', 'priority' => 1],
                ['title' => 'Asal Pelapor', 'priority' => 2],
                ['title' => 'Tanggal Layanan Informasi'],
                ['title' => 'Platform Layanan Informasi'],
                ['title' => 'Klasifikasi Layanan'],
                ['title' => 'Status'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($pengaduan as $index => $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->identitas_pelapor }}</td>
                        <td>{{ $item->nama_instansi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }} WIB</td>
                        <td>{{ $item->platform_pengaduan->nama_platform ?? '' }}</td>
                        <td>
                            @if($item->klasifikasi_layanan && $item->klasifikasi_layanan->isNotEmpty())
                                {{ $item->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->statuspengaduanid == 1)
                                <span class="badge bg-success"><i class="ti ti-circle-dashed-check me-1"></i> Buka</span>
                            @else
                                <span class="badge bg-danger"><i class="ti ti-circle-dashed-x me-1"></i> Tutup</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="pengaduan"
                                modalDeleteTarget="#modalDataDeleteLayanan{{ $item->id }}"
                                accessName="manage-pengaduan"
                            />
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
        <x-modal
            id="modalDataDeleteLayanan{{ $item->id }}" 
            :isDelete="true"
            action="{{ route('pengaduan.destroy', $item->id) }}" 
            method="DELETE"
        >
            <div class="mt-3">
                <label for="alasan_hapus" class="form-label">Alasan Dihapus <span class="text-danger">*</span></label>
                <textarea 
                    class="form-control" 
                    id="alasan_hapus" 
                    name="alasan_hapus" 
                    rows="3" 
                    placeholder="Tulis alasan disini..."
                    required oninvalid="this.setCustomValidity('Alasan penghapusan harus diisi!')" oninput="this.setCustomValidity('')"></textarea>
            </div>
        </x-modal>
    @endforeach
</x-app>
