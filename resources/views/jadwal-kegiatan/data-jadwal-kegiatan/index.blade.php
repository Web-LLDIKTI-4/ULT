<x-app>
    <x-slot:title>Jadwal Kegiatan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end align-items-start align-items-md-center mb-5 gap-3">
            <x-button 
                type="button" 
                class="btn-primary" 
                onclick="window.location.href='{{ route('jadwal-kegiatan.tampil') }}'"
            >
                <i class="ti ti-table"></i> Tampilkan Versi Tabel
            </x-button>
            <x-button 
                type="button" 
                class="btn-primary" 
                onclick="window.location.href='{{ route('jadwal-kegiatan.index') }}'"
            >
                <i class="ti ti-calendar"></i> Lihat Versi Kalendar
            </x-button>
        </div>
        
        <x-header-button-data 
            :create_route="'jadwal-kegiatan.create'" 
            table_id="jadwalKegiatanTable"
            :role_akses="[2]"
            :can_create="[2]"
            :is_import_export="false"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="jadwalKegiatanTable" 
            :data="$jadwal_kegiatan" 
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Kegiatan', 'priority' => 1],
                ['title' => 'PJ Kegiatan', 'priority' => 2],
                ['title' => 'Lokasi'],
                ['title' => 'Tanggal'],
                ['title' => 'Keterangan'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true" 
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($jadwal_kegiatan as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->nama_kegiatan }}</td>
                        <td>{{ $item->pj_kegiatan->nama_pj }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>{{ $item->keterangan }}</td>
                        <td>
                            <div class="d-flex gap-3 justify-content-start justify-content-md-center align-items-center">
                                <x-button type="button" class="btn-info text-white" onclick="window.location.href='{{ route('jadwal-kegiatan.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $item->id }}"
                                >
                                    <i class="ti ti-trash"></i>
                                </x-button>
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($jadwal_kegiatan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('jadwal-kegiatan.destroy', $item->id) }}" />
    @endforeach
</x-app>
