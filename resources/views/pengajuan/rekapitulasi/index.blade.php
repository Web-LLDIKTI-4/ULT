<x-app>
    @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
        <x-slot:title>Rekapitulasi Data Pengajuan</x-slot:title>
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
        @if (auth()->user()->roles->id === 2)
            <div class="d-flex justify-content-end gap-3 mb-5">
                <x-button 
                    type="button"
                    class="btn-primary text-white" 
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                        action="{{ route('pengajuan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengajuan" 
                        note="NOTE : Jika proses error maka pengguna dari pengusul tidak tersedia!"
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_pengajuan.xlsx') }}"
                    />
                <x-button 
                    type="button"
                    onclick="window.location.href='{{ request()->fullUrlWithQuery(['export' => 1, 'page' => null]) }}'"
                    class="btn-success" 
                >
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            </div>
        @endif
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('pengajuan.rekapitulasi') }}" method="GET" class="d-flex align-items-center gap-2 col-md-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('pengajuan.rekapitulasi') }}" method="GET" class="d-flex align-items-center gap-2 col-12 col-md-auto">
                <select id="sort" name="sort" class="form-select col" onchange="this.form.submit()">
                    <option value="newer">Terbaru</option>
                    <option value="older">Terlama</option>
                </select>
            </form>
            <x-search-form-data 
                :route="route('pengajuan.rekapitulasi')" 
                placeholder="Cari pengajuan..."
            />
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
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">Aksi</th>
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
                            @if ($item->status === 'approved')
                                <span class="badge rounded-pill px-3 py-2 bg-success text-white">
                                    <i class="ti ti-check"></i>
                                    Disetujui
                                </span>
                            @endif
                            <div class="d-flex justify-content-center gap-3 mt-3">
                                <x-button type="button" class="btn-warning text-white" data-bs-toggle="modal" data-bs-target="#cancelPengajuanModal{{ $item->id }}">
                                    <i class="ti ti-x"></i>
                                </x-button>
                                <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('pengajuan.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (auth()->user()->roles->id != 1 && $item->status === 'approved' && $item->pelaksanaan === 'daring')
                                    <a
                                        target="_blank"
                                        href="{{ $item->link_meeting }}"
                                        class="btn btn-sm btn-success"
                                    >
                                        <i class="ti ti-brand-zoom"></i>
                                    </a>
                                @endif
                            </div>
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
                            @if ($item->status === 'approved')
                                <span class="badge rounded-pill px-3 py-2 bg-success text-white">
                                    <i class="ti ti-check"></i>
                                    Disetujui
                                </span>
                            @endif
                        </td>
                        <td colspan="2" class="whitespace-nowrap">
                            <div class="d-flex justify-content-center gap-3 mt-3">
                                @if(now()->lte(\Carbon\Carbon::parse($item->tanggal)))
                                    <x-button type="button" class="btn-warning text-white" data-bs-toggle="modal" data-bs-target="#cancelPengajuanModal{{ $item->id }}">
                                        <i class="ti ti-x"></i>
                                    </x-button>
                                @endif
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('pengajuan.show', $item->id) }}'">
                                    <i class="ti ti-eye"></i>
                                </x-button>
                                @if (auth()->user()->roles->id != 1 && $item->status === 'approved' && $item->pelaksanaan === 'daring')
                                    <a
                                        target="_blank"
                                        href="{{ $item->link_meeting }}"
                                        class="btn btn-sm btn-success"
                                    >
                                        <i class="ti ti-brand-zoom"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data rekapitulasi pengajuan tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="7" class="text-center text-muted py-4">Data rekapitulasi pengajuan tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>
    @foreach ($pengajuan as $item)
        <x-modal-cancel-pengajuan 
            id="cancelPengajuanModal{{ $item->id }}" 
            id_item="{{ $item->id }}"
            title="Batalkan Pengajuan" 
            action="{{ route('pengajuan.cancel', $item->id) }}"
        />
    @endforeach
</x-app>
