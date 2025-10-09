<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>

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
        {{-- OPERATOR ULT dan SUPERADMIN --}}
        <div class="d-flex flex-column flex-md-row justify-content-end gap-3 mb-5">
            @if (auth()->user()->roles->id === 1 || auth()->user()->roles->id === 4 || auth()->user()->roles->id === 5)
                <x-button 
                    type="button"
                    class="btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                    action="{{ route('ult.import') }}" 
                    id="modalFileImport" 
                    title="Import Data Layanan ULT" 
                    accept=".xlsx,.xls,.csv" 
                    label="Pilih file Excel/CSV"
                    template_link="{{ asset('templates/template_layanan-ult.xlsx') }}"
                    />
            @endif

            @if (auth()->user()->roleid === 1 || auth()->user()->roleid === 4 || auth()->user()->roleid === 5 || auth()->user()->roleid === 6)
                <x-export-button 
                    tableId="ultTable" 
                    exportUrl="{{ route('ult.export') }}"
                    :mappingData="[
                        'jenis_layanan' => [
                            'collection' => $jenis_layanan,
                            'keyField' => 'id',
                            'nameField' => 'nama_layanan',
                            'paramName' => 'jenislayananid'
                        ]
                    ]" 
                />
            @endif
            </div>
        
        {{-- Datatables --}}
        <x-datatable
            id="ultTable"
            :data="$layananULT"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 3,
                    'label' => 'Jenis Layanan',
                    'type' => 'select',
                    'width' => '4',
                    'placeholder' => 'Semua Jenis Layanan',
                    'options' => collect($jenis_layanan)->mapWithKeys(function($item) {
                        return [$item->nama_layanan => ['display' => $item->nama_layanan]];
                    })->toArray()
                ]
            ]"
            :columns="[
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama', 'priority' => 1],
                ['title' => 'Asal / Nama Instansi / Nama PT', 'priority' => 2],
                ['title' => 'Jenis Layanan'],
                ['title' => 'Tanggal Masuk'],
                ['title' => 'Dokumen'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($layananULT as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->nama_instansi }}</td>
                        <td>{{ $item->jenis_layanan->nama_layanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->translatedFormat('d F Y') }} WIB</td>
                        <td class="text-left text-md-center">
                            @if($item->dokumen === 'YA')
                                <x-button 
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalQRCode{{ $item->id }}"
                                    type="button" 
                                    class="btn btn-secondary"
                                >
                                    <i class="ti ti-qrcode"></i>
                                </x-button>
                            @else
                                <x-button 
                                    type="button" 
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Dokumen tidak tersedia"
                                >
                                    <i class="ti ti-alert-triangle"></i>
                                </x-button>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1 justify-content-start justify-content-md-center">
                                <button type="button" class="btn btn-info btn-sm" onclick="window.location.href='{{ route('ult.detail', $item->id) }}'" title="Lihat Detail">
                                    <i class="ti ti-eye"></i>
                                </button>
                                @if (auth()->user()->roleid === 1 || auth()->user()->roleid === 4 || auth()->user()->roleid === 5)
                                    <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='{{ route('ult.edit', $item->id) }}'" title="Edit">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalDeleteData{{ $item->id }}" title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    <!-- Modal Array -->
    @foreach ($layananULT as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('ult.destroy', $item->id) }}" />

        <!-- Modal QR Code -->
        <div class="modal fade" id="modalQRCode{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header mb-3">
                        <h5 class="modal-title" id="modalQRCodeLabel{{ $item->id }}">QR Code</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex flex-column justify-content-center align-items-center" style="height: 300px;">
                        <!-- Menampilkan QR Code -->
                        <div id="qrCodeContainer{{ $item->id }}" class="text-center mb-1">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $item->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                        </div>
                        <p class="text-center fs-6">Scan QR code untuk membuka dokumen tanda terima dalam bentuk PDF.</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</x-app>
