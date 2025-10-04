<x-app>
    @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
        <x-slot:title>Data Pengajuan Audiensi</x-slot:title>
    @else
        <x-slot:title>Sekretaris Dashboard</x-slot:title>
    @endif

    <x-alert />
    
    <div class="card p-3">
        <x-filtering 
            :route="route('pengajuan.index')"
            :filters="[
                [
                    'type' => 'select',
                    'name' => 'status',
                    'placeholder' => 'Semua Status',
                    'options' => [
                        ['id' => 'pending', 'name' => 'Menunggu Verifikasi'],
                        ['id' => 'declined', 'name' => 'Ditolak'],
                        ['id' => 'canceled', 'name' => 'Dibatalkan'],
                    ],
                    'display_field' => 'name'
                ],
                [
                    'type' => 'select',
                    'name' => 'sort',
                    'placeholder' => 'Pilih Urutan',
                    'options' => [
                        ['id' => 'newer', 'name' => 'Terbaru'],
                        ['id' => 'older', 'name' => 'Terlama'],
                    ],
                    'display_field' => 'name'
                ]
            ]"
        />

        <!-- Datatable -->
        <x-datatable
            id="rekapitulasiPengajuanTable"
            :data="$pengajuan"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'Nama Pengusul', 'priority' => 2],
                ['title' => 'Perihal', 'priority' => 3],
                ['title' => 'Tanggal Perencanaan', 'priority' => 4],
                ['title' => 'Status', 'priority' => 5],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 6],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px', 'priority' => 7],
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
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->perihal }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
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
                                <span class="badge rounded-pill px-3 py-2 bg-danger text-white">
                                    <i class="ti ti-x"></i>
                                    Dibatalkan
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-start justify-content-md-center align-items-center">
                                <x-button 
                                    type="button" 
                                    onclick="location.href='{{ route('pengajuan.show', $item->id) }}'"
                                    class="btn-primary text-white"
                                >
                                    <i class="ti ti-eye"></i>
                                </x-button>
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
