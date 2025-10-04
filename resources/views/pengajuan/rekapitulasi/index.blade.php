<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    @error('file')
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                <strong>Gagal!</strong> {{ $message }}
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @enderror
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
                        action="{{ route('pengajuan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengajuan" 
                        note="NOTE : Jika proses error maka pengguna dari pengusul tidak tersedia!"
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_pengajuan.xlsx') }}"
                    />
                <x-button 
                    type="button"
                    onclick="window.location.href='{{ request()->fullUrlWithQuery(['export' => 1, 'page' => null]) }}'"
                    class="btn-success" 
                >
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            </div>
        @endif
        <x-filtering 
            :route="route('pengajuan.rekapitulasi')"
            :filters="[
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
                            @if ($item->status === 'approved')
                                <span class="badge rounded-pill px-3 py-2 bg-success text-white">
                                    <i class="ti ti-check"></i>
                                    Disetujui
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-start justify-content-md-center align-items-center">
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#cancelPengajuanModal{{ $item->id }}"
                                >
                                    <i class="ti ti-x" data-bs-toggle="tooltip" data-bs-title="Batalkan Rencana"></i>
                                </x-button>
                                @if ($item->pelaksanaan === 'daring' && $item->status === 'approved')
                                    <x-button 
                                        type="button"
                                        onclick="window.location.href='{{ $item->link_meeting }}'" 
                                        class="btn-success text-white"
                                        data-bs-title="Mulai Meeting"
                                        data-bs-toggle="tooltip"
                                    >
                                        <i class="ti ti-brand-zoom"></i>
                                    </x-button>
                                @endif
                                <x-button 
                                    type="button" 
                                    class="btn-primary text-white"
                                    onclick="window.location.href='{{ route('pengusul.pengajuan.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
    @foreach ($pengajuan as $item)
        <x-modal-cancel-pengajuan 
            id="cancelPengajuanModal{{ $item->id }}" 
            id_item="{{ $item->id }}"
            perihal="{{ $item->perihal }}"
            {{-- action route dinamis berdasarkan id item --}}
            action="{{ route('pengajuan.cancel', $item->id) }}"
        />
    @endforeach
</x-app>
