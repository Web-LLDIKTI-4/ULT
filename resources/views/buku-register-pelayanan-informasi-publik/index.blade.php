<x-app>
    <x-slot:title>Data Buku Register Pelayanan Informasi Publik</x-slot:title>

    <x-alert />
    @if(isset($import_errors) && count($import_errors))
        <div class="alert alert-danger">
            <ul>
                @foreach($import_errors as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-center justify-content-md-between align-items-center mb-5 gap-3 gap-md-0">
            @if (in_array(auth()->user()->roleid, [7]))
                <x-button 
                    type="button" 
                    class="btn-primary text-white" 
                    onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.create') }}'"
                >
                    <i class="ti ti-plus"></i> Tambah Data
                </x-button>
            @endif
            <div class="d-flex flex-column flex-md-row justify-content-end gap-3">
                <x-button 
                    type="button"
                    class="btn-primary col"
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                    action="{{ route('buku-register-pelayanan-informasi-publik.import') }}" 
                    id="modalFileImport" 
                    title="Import Data Panduan" 
                    accept=".xlsx,.xls,.csv" 
                    label="Pilih file Excel/CSV"
                />
                <x-export-button 
                    tableId="bukuRegisterPelayananInformasiPublikTable" 
                    exportUrl="{{ route('buku-register-pelayanan-informasi-publik.export') }}" 
                />
            </div>
        </div>
        
        {{-- Datatable --}}
        <x-datatable 
            id="bukuRegisterPelayananInformasiPublikTable"
            :data="$data"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nomor Register', 'priority' => 1],
                ['title' => 'Nama Pemohon', 'priority' => 2],
                ['title' => 'Alamat Pemohon'],
                ['title' => 'Kontak Pemohon'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($data as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor_register }}</td>
                        <td>{{ $item->nama_pemohon }}</td>
                        <td>{{ $item->alamat_pemohon }}</td>
                        <td>{{ $item->kontak_pemohon }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>

                                @if (in_array(auth()->user()->roleid, [7]))
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.edit', $item->id) }}'">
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
    {{-- Modal Array --}}
    @foreach ($data as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('buku-register-pelayanan-informasi-publik.destroy', $item->id) }}" />
    @endforeach
</x-app>
