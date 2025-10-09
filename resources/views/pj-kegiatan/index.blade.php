<x-app>
    <x-slot:title>Penanggung Jawab Kegiatan</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex justify-content-end gap-3 mb-5">
            <x-button 
                type="button" 
                class="btn-primary text-white" 
                onclick="window.location.href='{{ route('penanggung-jawab-kegiatan.create') }}'"
            >
                <i class="ti ti-plus"></i> Tambah Data
            </x-button>
        </div>
        
        {{-- Filtering --}}
        <x-filtering :route="route('penanggung-jawab-kegiatan.index')" />

        {{-- Datatable --}}
        <x-datatable 
            id="tablePenanggungJawabKegiatan"
            :data="$pj_kegiatan"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Kegiatan'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($pj_kegiatan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($pj_kegiatan->currentPage() - 1) * $pj_kegiatan->perPage() }}</td>
                        <td>{{ $item->nama_kegiatan }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('penanggung-jawab-kegiatan.edit', $item->id) }}'">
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
    @foreach ($pj_kegiatan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('penanggung-jawab-kegiatan.destroy', $item->id) }}" />
    @endforeach
</x-app>
