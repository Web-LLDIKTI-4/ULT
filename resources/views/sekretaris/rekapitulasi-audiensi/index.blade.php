<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    <div class="card p-3">
        @if (auth()->user()->roles->id === 2)
            <div class="d-flex justify-content-end gap-3 mb-5">
                <x-button 
                    type="button"
                    class="btn-primary text-white" 
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                        action="{{ route('sekretaris.rekapitulasi-audiensi.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengajuan" 
                        note="NOTE : Jika proses error maka pengguna dari pengusul tidak tersedia!"
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_rekapitulasi-audiensi.xlsx') }}"
                    />
                <x-export-button 
                    tableId="rekapitulasiAudiensiTable"
                    exportUrl="{{ route('sekretaris.rekapitulasi-audiensi.export') }}"
                />
            </div>
        @endif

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
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'Nama Tamu', 'priority' => 2],
                ['title' => 'Asal Tamu', 'priority' => 3],
                ['title' => 'Kontak Tamu', 'priority' => 4],
                ['title' => 'Tanggal Audiensi', 'priority' => 5],
                ['title' => 'Hasil Pertemuan', 'priority' => 6],
                ['title' => 'Catatan / Tindak Lanjut', 'priority' => 7],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 6],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px', 'priority' => 7],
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
                        <td>{{ $item->hasil }}</td>
                        <td>{{ $item->catatan }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('sekretaris.rekapitulasi-audiensi.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('sekretaris.rekapitulasi-audiensi.edit', $item->id) }}'">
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
            url_route="{{ route('sekretaris.rekapitulasi-audiensi.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>
