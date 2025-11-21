<x-app>
    <x-slot:title>Jadwal Kegiatan Pimpinan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            :create_route="'jadwal-kegiatan-pimpinan.create'" 
            table_id="jadwalKegiatanPimpinanTable"
            accessName="manage-jadwal-kegiatan-pimpinan"
            :is_import="true"
            :is_export="true"
            :import_route="'jadwal-kegiatan-pimpinan.import'"
            :export_route="'jadwal-kegiatan-pimpinan.export'"
            title="Jadwal Kegiatan Pimpinan"
            template="template-jadwal-kegiatan-pimpinan.xlsx"
        />

        {{-- Datatable --}}
        <x-datatable 
            id="jadwalKegiatanPimpinanTable" 
            :data="$jadwal_kegiatan_pimpinan" 
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Kegiatan', 'priority' => 1],
                ['title' => 'Tanggal Mulai', 'priority' => 2],
                ['title' => 'Tanggal Selesai'],
                ['title' => 'Tempat Kegiatan'],
                ['title' => 'Keterangan'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true" 
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($jadwal_kegiatan_pimpinan as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->nama_kegiatan }}</td>
                        <td>{{ $item->tanggal_mulai_acara ? \Carbon\Carbon::parse($item->tanggal_mulai_acara)->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}</td>
                        <td>{{ $item->tanggal_selesai_acara ? \Carbon\Carbon::parse($item->tanggal_selesai_acara)->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}</td>
                        <td>{{ $item->tempat_kegiatan }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="jadwal-kegiatan-pimpinan"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-jadwal-kegiatan-pimpinan"
                            />
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($jadwal_kegiatan_pimpinan as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('jadwal-kegiatan-pimpinan.destroy', $item->id) }}" 
            accessName="manage-jadwal-kegiatan-pimpinan"
        />
    @endforeach
</x-app>
