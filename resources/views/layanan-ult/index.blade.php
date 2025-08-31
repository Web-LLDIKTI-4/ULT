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
        @if (auth()->user()->roles->id === 4 || auth()->user()->roles->id === 1)
            <div class="d-flex flex-column flex-md-row justify-content-end gap-3 mb-5">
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
                <x-button 
                    type="button"
                    onclick="window.location.href='{{ route('ult.export') }}'"
                    class="btn-success" 
                >
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            </div>
        @endif
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('ult.index') }}" method="GET" class="d-flex align-items-center gap-2 col">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('ult.index') }}" method="GET" class="d-flex gap-2 col">
                <select id="klasifikasi" name="klasifikasi" class="form-select" onchange="this.form.submit()">
                    <option value="">- Semua Jenis Layanan -</option>
                    @foreach($klasifikasi_layanan as $klasifikasi)
                        <option value="{{ $klasifikasi->id }}" {{ request('klasifikasi') == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('ult.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="border rounded-3 overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dokumen</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Layanan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layananULT as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($layananULT->currentPage() - 1) * $layananULT->perPage() }}
                            </td>
                            <td class="whitespace-nowrap text-center">
                                @if ($item->dokumen === 'YA')
                                    <x-button 
                                        type="button" 
                                        class="btn-secondary col" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalQRCode{{ $item->id }}"
                                    >
                                        <i class="ti ti-qrcode"></i>
                                    </x-button>
                                @else
                                    <span>-</span>
                                @endif
                                <!-- Modal QR Code -->
                                <div class="modal fade" id="modalQRCode{{ $item->id }}" tabindex="-1" aria-labelledby="modalQRCodeLabel{{ $item->id }}" aria-hidden="true">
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
                            </td>
                            <td class="whitespace-nowrap">{{ $item->tanggal }}</td>
                            <td class="whitespace-nowrap">
                                {{ $item->nama }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->asal }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->klasifikasi_layanan->nama_klasifikasi }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->tujuan }}
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('ult.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('ult.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        id="{{ $item->id }}"
                                        class="btn-danger col" 
                                        url_route="{{ route('ult.destroy', $item->id) }}"
                                        component_type="modal_delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#{{ $item->id }}ModalConfirmDelete"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Data layanan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$layananULT" />
    </div>
</x-app>