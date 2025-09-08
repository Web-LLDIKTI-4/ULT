<x-app>
    <x-slot:title>Kategori Pelapor</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('jadwal-kegiatan.data') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('jadwal-kegiatan.data') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Data Table -->
        <x-table :data="$jadwal_kegiatan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Kegiatan</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PJ Kegiatan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal_kegiatan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($jadwal_kegiatan->currentPage() - 1) * $jadwal_kegiatan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $item->nama_kegiatan }}
                            <br />
                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</span>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="whitespace-nowrap bg-light">
                            <strong>Tanggal : </strong> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB
                            <br />
                            <strong>Nama Kegiatan : </strong> {{ $item->nama_kegiatan }}
                            <br />
                            <strong>Penanggung Jawab Kegiatan : </strong> {{ $item->pj_kegiatan->nama_pj }}
                            <br />
                            <strong>Lokasi : </strong> {{ $item->lokasi }}
                            <br />
                            <strong>Keterangan : </strong> {!! format_text($item->keterangan) !!}
                            <div class="d-flex justify-content-center gap-3 mt-3">
                                <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('jadwal-kegiatan.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger col"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $item->id }}"
                                >
                                    <i class="ti ti-trash"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($jadwal_kegiatan->currentPage() - 1) * $jadwal_kegiatan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td class="whitespace-nowrap">{{ $item->nama_kegiatan }}</td>
                        <td class="whitespace-nowrap">{{ $item->pj_kegiatan->nama_pj }}</td>
                        <td class="whitespace-nowrap">{{ $item->lokasi }}</td>
                        <td class="whitespace-nowrap">{{ $item->keterangan }}</td>
                        <td colspan="2" class="whitespace-nowrap">
                            <div class="d-flex justify-content-center gap-3">
                                <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('jadwal-kegiatan.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger col"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $item->id }}"
                                >
                                    <i class="ti ti-trash"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data jadwal kegiatan tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="7" class="text-center text-muted py-4">Data jadwal kegiatan tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($jadwal_kegiatan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('jadwal-kegiatan.destroy', $item->id) }}" />
    @endforeach
</x-app>