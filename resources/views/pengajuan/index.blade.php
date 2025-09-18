<x-app>
    @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
        <x-slot:title>Data Pengajuan Audiensi</x-slot:title>
    @else
        <x-slot:title>Sekretaris Dashboard</x-slot:title>
    @endif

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
        <div class="d-flex flex-column flex-md-row mb-3 gap-3">
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-12 col-md-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-12 col-md-auto">
                <select id="status" name="status" class="form-select col" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu Disetujui</option>
                    <option value="declined">Ditolak</option>
                </select>
            </form>
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-12 col-md-auto">
                <select id="sort" name="sort" class="form-select col" onchange="this.form.submit()">
                    <option value="newer">Terbaru</option>
                    <option value="older">Terlama</option>
                </select>
            </form>
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex gap-2 ms-auto" id="searchForm" autocomplete="off">
                <input type="text" name="query" class="form-control" placeholder="Cari pengajuan..." id="searchInput" value="{{ request('query') }}">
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
        <!-- Data Table -->
        <x-table :data="$pengajuan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pengajuan</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengusul</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    @if (auth()->user()->roles->id != 1)
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $item->perihal }}
                            <br />
                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB</span>
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="whitespace-nowrap bg-light">
                            <strong>Tanggal Pengajuan : </strong> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y, H:i') }} WIB
                            <br />
                            <strong>Perihal : </strong> {{ $item->perihal }}
                            <br />
                            <strong>Nama Pengusul : </strong> {{ $item->user->name }}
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
                            @else 
                                <span class="badge rounded-pill px-3 py-2 bg-danger text-white">
                                    <i class="ti ti-x"></i>
                                    Ditolak
                                </span>
                            @endif
                            
                            @if (auth()->user()->roles->id != 1)
                                <div class="d-flex justify-content-center gap-3 mt-3">
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('pengajuan.edit', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                </div>
                            @endif
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap">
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
                            @else 
                                <span class="badge rounded-pill px-3 py-2 bg-danger text-white">
                                    <i class="ti ti-x"></i>
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        
                        @if (auth()->user()->roles->id != 1)
                            <td colspan="2" class="whitespace-nowrap">
                                <div class="d-flex justify-content-center gap-3 mt-3">
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('pengajuan.edit', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                </div>
                            </td>
                        @endif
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
