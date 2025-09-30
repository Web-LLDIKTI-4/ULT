<x-app>
    <x-slot:title>Riwayat Pengajuan Audiensi</x-slot:title>

    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('pengusul.history.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('pengusul.history.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <select id="status" name="status" class="form-select w-full md:w-auto mx-2" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'approved', 'declined', 'canceled'] as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            @if($status == 'pending')
                                Menunggu Disetujui
                            @elseif($status == 'approved')
                                Disetujui
                            @elseif($status == 'declined')
                                Ditolak
                            @else
                                Dibatalkan
                            @endif
                        </option>
                    @endforeach
                </select>
            </form>
            <x-search-form-data :route="route('pengusul.history.index')" />
        </div>
        <!-- Data Table -->
        <x-table :data="$pengajuan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pengajuan</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengusul</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Perencanaan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap d-flex justify-content-between align-items-center">
                            <div>
                                {{ $item->perihal }}
                                <br />
                                <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</span>
                            </div>
                            <i class="ti ti-chevron-down"></i>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="whitespace-nowrap bg-light">
                            <strong>Tanggal Rencana Pertemuan : </strong> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB
                            <br />
                            <strong>Perihal : </strong> {{ $item->perihal }}
                            <br />
                            <strong>Pelaksanaan : </strong> {{ $item->pelaksanaan }}
                            <br />
                            <strong>Status : </strong>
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

                            <div class="d-flex justify-content-center gap-3 mt-3">
                                <x-button 
                                    type="button" 
                                    class="btn-primary text-white"
                                    onclick="window.location.href='{{ route('pengusul.history.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->user->name }}</td>
                        <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td class="whitespace-nowrap">{{ $item->perihal }}</td>
                        <td class="whitespace-nowrap">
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
                        <td class="whitespace-nowrap">
                            <x-button 
                                type="button" 
                                class="btn-primary text-white"
                                onclick="window.location.href='{{ route('pengusul.history.show', $item->id) }}'">
                                <i class="ti ti-eye"></i>
                            </x-button>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data pengajuan tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="7" class="text-center text-muted py-4">Data pengajuan tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>
</x-app>
