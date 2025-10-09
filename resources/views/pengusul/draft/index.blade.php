<x-app>
    <x-slot:title>Pengajuan Audiensi</x-slot:title>

    <div class="card p-3">
        <!-- Data Table -->
        <x-datatable
            :data="$pengajuan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'Perihal', 'priority' => 2],
                ['title' => 'Tanggal Perencanaan', 'priority' => 3],
                ['title' => 'Status', 'priority' => 6],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 7],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($pengajuan as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td>{{ $item->perihal }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
                            @if ($item->status === 'draft')
                                <span class="badge rounded-pill px-3 py-2 bg-secondary text-white">
                                    <i class="ti ti-alert-circle"></i>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-start justify-content-md-center align-items-center">
                                <x-button 
                                    type="button" 
                                    class="btn-success text-white"
                                    onclick="window.location.href='{{ route('pengusul.pengajuan.ajukan', $item->id) }}'"
                                    data-bs-title="Ajukan Pengajuan"
                                    data-bs-toggle="tooltip"
                                >
                                    <i class="ti ti-send"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-primary text-white"
                                    onclick="window.location.href='{{ route('pengusul.pengajuan.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
