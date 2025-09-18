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
                        action="{{ route('pengaduan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengaduan" 
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_pengaduan.xlsx') }}"
                    />
                    <x-button 
                        type="button"
                        onclick="window.location.href='{{ route('pengaduan.export') }}'"
                        class="btn-success text-white" 
                    >
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                </div>
        @endif
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2  col">
                <select id="statuslayananid" name="statuslayananid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Status -</option>
                    @foreach($status_tindaklanjut as $status)
                        <option value="{{ $status->id }}" {{ request('statustindaklanjutid') == $status->id ? 'selected' : '' }}>{{ $status->nama_status_tindaklanjut }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2 col">
                <select id="platformid" name="platformid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Platform Pengaduan -</option>
                    @foreach($platform_pengaduan as $item)
                        <option value="{{ $item->id }}" {{ request('platformid') == $item->id ? 'selected' : '' }}>{{ $item->nama_platform }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2 col">
                <select id="klasifikasilayananid" name="klasifikasilayananid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Klasifikasi Layanan -</option>
                    @foreach($klasifikasi_layanan as $klasifikasi)
                        <option value="{{ $klasifikasi->id }}" {{ request('klasifikasilayananid') == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('penanggung-jawab-kegiatan.index') }}" method="GET" class="d-flex gap-2" id="searchForm" autocomplete="off">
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

        <!-- Table -->
        <x-table :data="$pengaduan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-table-row d-md-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pengaduan</th>
                </tr>
                {{-- Desktop View --}}
                <tr class="d-none d-md-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Identitas Pelapor</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Platform Pengaduan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klasifikasi Layanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengaduan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-table-row d-md-none" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor:pointer;">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($pengaduan->currentPage() - 1) * $pengaduan->perPage() }}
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
                                <div class="mb-2"><strong>Jenis Pelayanan:</strong> {{ $item->platform_pengaduan->nama_platform }}</div>
                                <div class="mb-2"><strong>Klasifikasi Layanan:</strong> {{ $item->klasifikasi_layanan->nama_klasifikasi }}</div>
                                <div class="mb-2">
                                    <strong>Status Layanan:</strong> 
                                    <span class="badge border-0 @if ($item->status_tindaklanjut->id === 1) bg-success @elseif($item->status_tindaklanjut->id === 2) bg-warning @else bg-secondary @endif">
                                        {{ $item->status_tindaklanjut->nama_status }}
                                    </span>
                                </div>
                                <div class="d-flex gap-3 justify-content-center">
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
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($pengaduan->currentPage() - 1) * $pengaduan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap">{{ $item->nama }}</td>
                        <td class="whitespace-nowrap">{{ $item->platform_pengaduan->nama_platform }}</td>
                        <td class="whitespace-nowrap">{{ $item->klasifikasi_layanan->nama_klasifikasi }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge border-0 @if ($item->status_tindaklanjut->id === 1) bg-success @elseif($item->status_tindaklanjut->id === 2) bg-warning @else bg-secondary @endif">
                                {{ $item->status_tindaklanjut->nama_status_tindaklanjut }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="d-flex gap-3 justify-content-center">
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
    @foreach ($pengaduan as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('layanan.destroy', $item->id) }}" />
    @endforeach
</x-app>