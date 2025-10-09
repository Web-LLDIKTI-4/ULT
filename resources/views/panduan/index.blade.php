<x-app>
    <x-slot:title>Panduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        @if (auth()->user()->roles->id === 1)
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-5">
                <x-button 
                    type="button" 
                    class="btn-primary text-white" 
                    onclick="window.location.href='{{ route('panduan.create') }}'"
                >
                    <i class="ti ti-plus"></i> Tambah Data
                </x-button>
                <div class="d-flex flex-column flex-md-row justify-content-end gap-3">
                    <x-button 
                        type="button"
                        class="btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalFileImport"
                    >
                        <i class="ti ti-file-import"></i> Import
                    </x-button>
                    <x-modal-file-import 
                        action="{{ route('panduan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Panduan" 
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                    />
                    <x-button 
                        type="button"
                        onclick="window.location.href='{{ route('panduan.export') }}'"
                        class="btn-success text-white" 
                    >
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                </div>
            </div>
        @endif
        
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
                ['title' => 'No.', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'Judul Panduan', 'priority' => 2],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 3],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true" 
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($panduan as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($panduan->currentPage() - 1) * $panduan->perPage() }}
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
