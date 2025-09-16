<x-app>
    <x-slot:title>Data Layanan</x-slot:title>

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
        {{-- OPERATOR LAYANAN dan SUPERADMIN --}}
        @if (auth()->user()->roles->id === 3 || auth()->user()->roles->id === 1)
                <div class="d-flex justify-content-end gap-3 mb-5">
                    <x-button 
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalFileImport"
                    >
                        <i class="ti ti-file-import"></i> Import
                    </x-button>
                    <x-modal-file-import 
                        action="{{ route('layanan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengaduan" 
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_layanan.xlsx') }}"
                    />
                    <x-button 
                        type="button"
                        onclick="window.location.href='{{ route('layanan.export') }}'"
                        class="btn-success text-white" 
                    >
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                </div>
        @endif
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('layanan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('layanan.index') }}" method="GET" class="d-flex gap-2  col">
                <select id="statuslayananid" name="statuslayananid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Status -</option>
                    @foreach($status_layanan as $status)
                        <option value="{{ $status->id }}" {{ request('statuslayananid') == $status->id ? 'selected' : '' }}>{{ $status->nama_status }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('layanan.index') }}" method="GET" class="d-flex gap-2 col">
                <select id="jenispelayananid" name="jenispelayananid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Jenis Pelayanan -</option>
                    @foreach($jenis_pelayanan as $item)
                        <option value="{{ $item->id }}" {{ request('jenispelayananid') == $item->id ? 'selected' : '' }}>{{ $item->nama_jenis_pelayanan }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('layanan.index') }}" method="GET" class="d-flex gap-2 col">
                <select id="klasifikasilayananid" name="klasifikasilayananid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Jenis Layanan -</option>
                    @foreach($klasifikasi_layanan as $klasifikasi)
                        <option value="{{ $klasifikasi->id }}" {{ request('klasifikasilayananid') == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('layanan.index') }}" method="GET" class="d-flex gap-2 col">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        <!-- Table -->
        <x-table :data="$layanan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-table-row d-md-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pelayanan</th>
                </tr>
                {{-- Desktop View --}}
                <tr class="d-none d-md-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Identitas Pelapor</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Pelayanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Layanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($layanan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-table-row d-md-none" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor:pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($layanan->currentPage() - 1) * $layanan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap w-100">
                            <span class="fw-semibold">{{ $item->nama }}</span>
                            <br />
                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</span>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="bg-light">
                            <div class="p-3 m-0">
                                <div class="mb-2"><strong>Nama:</strong> {{ $item->nama }}</div>
                                <div class="mb-2"><strong>Jenis Pelayanan:</strong> {{ $item->jenis_pelayanan->nama_jenis_pelayanan }}</div>
                                <div class="mb-2"><strong>Klasifikasi Layanan:</strong> {{ $item->klasifikasi_layanan->nama_klasifikasi }}</div>
                                <div class="mb-2">
                                    <strong>Status Layanan:</strong> 
                                    <span class="badge border-0 @if ($item->status_layanan->id === 1) bg-success @elseif($item->status_layanan->id === 2) bg-warning @else bg-secondary @endif">
                                        {{ $item->status_layanan->nama_status }}
                                    </span>
                                </div>
                                <div class="mb-2 d-flex gap-2">
                                    <x-button type="button" class="btn-info text-sm" onclick="window.location.href='{{ route('layanan.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    @if (auth()->user()->roles->id === 3)
                                        <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('layanan.edit', $item->id) }}'">
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button"
                                            class="btn-danger"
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
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($layanan->currentPage() - 1) * $layanan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap">{{ $item->nama }}</td>
                        <td class="whitespace-nowrap">{{ $item->jenis_pelayanan->nama_jenis_pelayanan }}</td>
                        <td class="whitespace-nowrap">{{ $item->klasifikasi_layanan->nama_klasifikasi }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge border-0 @if ($item->status_layanan->id === 1) bg-success @elseif($item->status_layanan->id === 2) bg-warning @else bg-secondary @endif">
                                {{ $item->status_layanan->nama_status }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="mb-2 d-flex gap-2">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('layanan.detail', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (auth()->user()->roles->id === 3)
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('layanan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button"
                                        class="btn-danger"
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
    @foreach ($layanan as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('layanan.destroy', $item->id) }}" />
    @endforeach
</x-app>