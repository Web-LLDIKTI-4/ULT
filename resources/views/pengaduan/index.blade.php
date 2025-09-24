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
                        accept=".xlsx,.xls,.zip" 
                        label="Pilih file Excel/ZIP"
                        template_link_zip="{{ asset('templates/template_pengaduan_zip.zip') }}"
                        template_link="{{ asset('templates/template_pengaduan.xlsx') }}"
                    />
                    {{-- Tombol Export disinkronkan dengan filter aktif --}}
                    <x-button 
                        type="button"
                        class="btn-success"
                        onclick="window.location.href='{{ request()->fullUrlWithQuery(['export' => 1, 'page' => null]) }}'">
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                </div>
        @endif
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <label for="limit">Tampilkan</label>
                    <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                        @foreach([5, 10, 25, 50, 100] as $limit)
                            <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                    <span class="text-truncate">data per halaman</span>
                </div>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <select id="statuspengaduanid" name="statuspengaduanid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Status Pengaduan -</option>
                    @foreach($status_pengaduan as $status)
                        <option value="{{ $status->id }}" {{ request('statuspengaduanid') == $status->id ? 'selected' : '' }}>{{ $status->nama_status_pengaduan }}</option>
                    @endforeach
                </select>

                <select id="platformid" name="platformid" class="form-select mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Platform Pengaduan -</option>
                    @foreach($platform_pengaduan as $item)
                        <option value="{{ $item->id }}" {{ request('platformid') == $item->id ? 'selected' : '' }}>{{ $item->nama_platform }}</option>
                    @endforeach
                </select>
            </form>
            <x-search-form-data 
                :route="route('pengaduan.index')" 
                placeholder="Cari pengaduan..."
            />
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
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengaduan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rentan Waktu Tindak Lanjut</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Platform Pengaduan</th>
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
                            <span class="fw-semibold">{{ $item->identitas_pelapor }}</span>
                            <br />
                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }}</span>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="bg-light">
                            <div class="p-3 m-0">
                                <div class="mb-2"><strong>Nama:</strong> {{ $item->nama }}</div>
                                <div class="mb-2"><strong>Jenis Platform:</strong> {{ $item->platform_pengaduan->nama_platform }}</div>
                                <div class="mb-2">
                                    <strong>Status Pengaduan:</strong> 
                                    <span class="badge border-0 @if ($item->status_pengaduan->id === 1) bg-success @elseif($item->status_pengaduan->id === 2) bg-warning @else bg-secondary @endif">
                                        {{ $item->status_pengaduan->nama_status_pengaduan }}
                                    </span>
                                </div>
                                <div class="d-flex gap-3 justify-content-center">
                                    <x-button type="button" class="btn-info text-sm" onclick="window.location.href='{{ route('pengaduan.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    @if (auth()->user()->roles->id === 3)
                                        <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('pengaduan.edit', $item->id) }}'">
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
                        <td class="whitespace-nowrap">{{ $item->identitas_pelapor }}</td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap">
                            @if ($item->tanggal_pengaduan_tertutup)
                                @php
                                    $start = \Carbon\Carbon::parse($item->tanggal_pengaduan);
                                    $end = \Carbon\Carbon::parse($item->tanggal_pengaduan_tertutup);
                                    $days = $start->diffInDays($end); // gunakan ->diffInDays($end, false) jika perlu nilai negatif
                                @endphp
                                {{ $days }} hari
                            @else
                                -
                            @endif
                        </td>
                        <td class="whitespace-nowrap">{{ $item->platform_pengaduan->nama_platform }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge border-0 @if ($item->status_pengaduan->id === 1) bg-success @elseif($item->status_pengaduan->id === 2) bg-warning @else bg-secondary @endif">
                                {{ $item->status_pengaduan->nama_status_pengaduan }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="d-flex gap-3 justify-content-center">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('pengaduan.detail', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (auth()->user()->roles->id === 3)
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('pengaduan.edit', $item->id) }}'">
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
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('pengaduan.destroy', $item->id) }}" />
    @endforeach
</x-app>