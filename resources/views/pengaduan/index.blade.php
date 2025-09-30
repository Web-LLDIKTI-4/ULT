<x-app>
    <x-slot:title>Data Pengaduan</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        {{-- OPERATOR PENGADUAN dan SUPERADMIN --}}
        <div class="d-flex justify-content-end gap-3 mb-5">
                @if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1)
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
                @endif

                @if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1 || auth()->user()->roleid === 5)
                    {{-- Tombol Export disinkronkan dengan filter aktif --}}
                    <x-button 
                        type="button"
                        class="btn-success"
                        onclick="window.location.href='{{ request()->fullUrlWithQuery(['export' => 1, 'page' => null]) }}'">
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                @endif
            </div>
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
            <x-search-form-data :route="route('pengaduan.index')" />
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
                        <td class="whitespace-nowrap w-100 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold">{{ $item->identitas_pelapor }}</span>
                                <br />
                                <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }}</span>
                            </div>
                            <i class="ti ti-chevron-down"></i>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="bg-light">
                            <div class="d-flex gap-3 justify-content-center align-items-center">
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
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-none d-md-table-row">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($pengaduan->currentPage() - 1) * $pengaduan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->identitas_pelapor }}</td>
                        <td class="whitespace-nowrap text-center">{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                        <td class="whitespace-nowrap text-center">
                            @if ($item->tanggal_penyelesaian_pengaduan)
                                @php
                                    $start = \Carbon\Carbon::parse($item->tanggal_pengaduan);
                                    $end = \Carbon\Carbon::parse($item->tanggal_penyelesaian_pengaduan);
                                    $days = $start->diffInDays($end); // gunakan ->diffInDays($end, false) jika perlu nilai negatif
                                @endphp
                                {{ $days }} hari
                            @else
                                -
                            @endif
                        </td>
                        <td class="whitespace-nowrap text-center">{{ $item->platform_pengaduan->nama_platform }}</td>
                        <td class="whitespace-nowrap text-center">
                            <span class="badge border-0 @if ($item->status_pengaduan->id === 1) bg-success @elseif($item->status_pengaduan->id === 2) bg-danger @else bg-secondary @endif">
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