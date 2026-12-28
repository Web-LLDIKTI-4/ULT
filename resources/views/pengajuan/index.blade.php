<x-app>
    @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
        <x-slot:title>Data Pengajuan Audiensi</x-slot:title>
    @else
        <x-slot:title>Sekretaris Dashboard</x-slot:title>
    @endif

    <x-alert />
    
    <div class="card p-3">
        <!-- Datatable -->
        <x-datatable
            id="rekapitulasiPengajuanTable"
            :data="$pengajuan"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 4,
                    'label' => 'Status',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Status',
                    'options' => [
                        ['value' => 'Menunggu Verifikasi', 'display' => 'Menunggu Verifikasi'],
                        ['value' => 'Ditolak', 'display' => 'Ditolak'],
                        ['value' => 'Dibatalkan', 'display' => 'Dibatalkan'],
                    ]
                ]
            ]"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Pengusul', 'priority' => 1],
                ['title' => 'Perihal', 'priority' => 2],
                ['title' => 'Tanggal Perencanaan'],
                ['title' => 'Status'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($pengajuan as $item)
                    <tr data-id="{{ $item->id }}">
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
                                @canAccess('manage-pengajuan', 'show')
                                    <x-button 
                                        type="button" 
                                        onclick="location.href='{{ route('pengajuan.show', $item->id) }}'"
                                        class="btn-primary text-white"
                                    >
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                @endcanAccess
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
