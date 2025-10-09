<x-app>
    <x-slot:title>Status Pengaduan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex justify-content-end gap-3 mb-5">
            <x-button 
                type="button" 
                class="btn-primary text-white" 
                onclick="window.location.href='{{ route('status-pengaduan.create') }}'"
            >
                <i class="ti ti-plus"></i> Tambah Data
            </x-button>
        </div>

        {{-- Datatable --}}
        <x-datatable 
            id="tableStatusPengaduan"
            :data="$status_pengaduan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Status Pengaduan'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($status_pengaduan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($status_pengaduan->currentPage() - 1) * $status_pengaduan->perPage() }}</td>
                        <td>{{ $item->nama_status_pengaduan }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('status-pengaduan.edit', $item->id) }}'">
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
    @foreach ($status_pengaduan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('status-pengaduan.destroy', $item->id) }}" />
    @endforeach
</x-app>
