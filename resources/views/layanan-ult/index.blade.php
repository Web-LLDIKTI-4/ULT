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
            <form action="{{ route('ult.index') }}" method="GET" class="d-flex align-items-center gap-2 w-auto">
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
            <form action="{{ route('ult.index') }}" method="GET" class="d-flex gap-2" id="searchForm" autocomplete="off">
                <input type="text" name="query" class="form-control" placeholder="Cari pengaduan..." id="searchInput" value="{{ request('query') }}">
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let timer;
                    const input = document.getElementById('searchInput');
                    const form = document.getElementById('searchForm');
                    input.addEventListener('input', function () {
                        clearTimeout(timer);
                        timer = setTimeout(() => {
                            form.submit();
                        }, 400); // debounce 400ms
                    });
                });
            </script>
        </div>
        <!-- Desktop Table -->
        <x-table :data="$layananULT">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-table-row d-md-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                </tr>
                {{-- Desktop View --}}
                <tr class="d-none d-md-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dokumen</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klasifikasi Layanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($layananULT as $item)
                    {{-- Mobile View --}}
                    <tr class="d-table-row d-md-none" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor:pointer;">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($layananULT->currentPage() - 1) * $layananULT->perPage() }}
                        </td>
                        <td class="whitespace-nowrap w-100">
                            <span class="fw-semibold">{{ $item->perihal }}</span>
                            <br />
                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</span>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="bg-light">
                            <div class="p-3 m-0">
                                <div class="mb-2"><strong>Nama:</strong> {{ $item->nama }}</div>
                                <div class="mb-2"><strong>Asal:</strong> {{ $item->asal }}</div>
                                <div class="mb-2"><strong>Jenis Layanan:</strong> {{ $item->klasifikasi_layanan->nama_klasifikasi }}</div>
                                <div class="mb-2"><strong>Dokumen:</strong> 
                                    @if ($item->dokumen === 'YA')
                                        <x-button type="button" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#modalQRCode{{ $item->id }}">
                                            <i class="ti ti-qrcode"></i>
                                        </x-button>
                                    @else
                                        <span>-</span>
                                    @endif
                                </div>
                                <div class="mb-2 d-flex gap-2">
                                    <x-button type="button" class="btn-info text-sm" onclick="window.location.href='{{ route('ult.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    @if (auth()->user()->roles->id === 3)
                                        <x-button type="button" class="btn-primary text-sm" onclick="window.location.href='{{ route('ult.edit', $item->id) }}'">
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button" 
                                            class="btn-danger text-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDeleteData{{ $item->id }}"
                                        >
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-none d-md-table-row">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($layananULT->currentPage() - 1) * $layananULT->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($item->dokumen === 'YA')
                                <x-button type="button" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#modalQRCode{{ $item->id }}">
                                    <i class="ti ti-qrcode"></i>
                                </x-button>
                            @else
                                <span class="badge border-0 bg-danger">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap">{{ $item->perihal }}</td>
                        <td class="whitespace-nowrap">{{ $item->nama }}</td>
                        <td class="whitespace-nowrap">{{ $item->asal }}</td>
                        <td class="whitespace-nowrap">{{ $item->klasifikasi_layanan->nama_klasifikasi }}</td>
                        <td class="whitespace-nowrap">
                            <div class="mb-2 d-flex gap-2">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('ult.detail', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (auth()->user()->roles->id === 4)
                                    <x-button type="button" class="btn-primary text-sm" onclick="window.location.href='{{ route('ult.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        class="btn-danger text-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDeleteData{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-table-row d-md-none">
                        <td colspan="2" class="text-center text-muted py-4">Data layanan tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="8" class="text-center text-muted py-4">Data layanan tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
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