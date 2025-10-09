<x-app>
    <x-slot:title>Loket</x-slot:title>

    <x-alert />
    <div class="card p-3">
        @if(auth()->user()->id == 1)
            <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
                <x-button
                    type="button"
                    class="btn-primary"
                    onclick="window.location.href='{{ route('antrian.loket.create') }}'">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Data
                </x-button>
            </div>
        @endif

        {{-- Datables --}}
        <x-datatable 
            id="loketTable"
            :data="$lokets"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Loket', 'priority' => 1],
                ['title' => 'Nama Penerima', 'priority' => 2],
                ['title' => 'Nomor Antrian Saat Ini'],
                ['title' => 'Status'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="false"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($lokets as $item)
                    <tr class="d-md-table-row d-none">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            {{ $item->servingQueue->number ?? 'Tidak Ada Antrian' }}
                        </td>
                        <td>
                            @if ($item->is_active)
                                @if ($item->servingQueue)
                                    <span class="badge bg-success">Sedang Melayani</span>
                                @else
                                    <span class="badge bg-danger">Tidak Sedang Melayani</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="d-flex gap-3 justify-content-center">
                            @if (auth()->user()->roles->id == 1)
                                <x-button 
                                    type="button" 
                                    class="btn-primary text-white"
                                    onclick="window.location.href='{{ route('antrian.loket.edit', $item->id) }}'">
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
                            @else 
                                @if ($item->is_active)
                                    @if (!$item->servingQueue)
                                        <x-button 
                                            type="button" 
                                            id="btnCalled"
                                            class="btn-success col text-white"
                                            component_type="loading"
                                            onclick="window.location.href='{{ route('antrian.loket.called', $item->id) }}'">
                                            Panggil Antrian Berikutnya
                                        </x-button>
                                    @else
                                        <x-button 
                                            type="button" 
                                            class="btn-success col text-white"
                                            onclick="window.location.href='{{ route('antrian.loket.finished', $item->id) }}'">
                                            Selesai Melayani
                                        </x-button>
                                    @endif
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($lokets as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('antrian.loket.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>
