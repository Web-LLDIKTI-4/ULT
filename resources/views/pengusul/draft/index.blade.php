<x-app>
    <x-slot:title>Pengajuan Audiensi</x-slot:title>

    <div class="card p-3">
        <x-filtering :route="route('pengusul.pengajuan.draft')" />

        <!-- Data Table -->
        <x-datatable
            :data="$pengajuan"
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
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->perihal }}</td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td class="whitespace-nowrap">
                            @if ($item->status === 'pending')
                                <span class="badge rounded-pill px-3 py-2 bg-warning text-white">
                                    <i class="ti ti-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            @elseif ($item->status === 'approved')
                                <span class="badge rounded-pill px-3 py-2 bg-success text-white">
                                    <i class="ti ti-check"></i>
                                    Disetujui
                                </span>
                            @elseif ($item->status === 'declined') 
                                <span class="badge rounded-pill px-3 py-2 bg-danger text-white">
                                    <i class="ti ti-x"></i>
                                    Ditolak
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2 bg-secondary text-white">
                                    <i class="ti ti-alert-circle"></i>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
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
