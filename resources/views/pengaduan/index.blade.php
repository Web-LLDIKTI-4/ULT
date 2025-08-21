<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Data Pengaduan</x-slot:title>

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
        {{-- OPERATOR PENGADUAN dan SUPERADMIN --}}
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
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2">
                <select id="status" name="status" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Status -</option>
                    @foreach($status_layanan as $status)
                        <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>{{ $status->nama_status }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2">
                <select id="klasifikasi" name="klasifikasi" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Jenis Layanan -</option>
                    @foreach($klasifikasi_layanan as $klasifikasi)
                        <option value="{{ $klasifikasi->id }}" {{ request('klasifikasi') == $klasifikasi->id ? 'selected' : '' }}>{{ $klasifikasi->nama_klasifikasi }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-2 col">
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
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Identitas Pelapor</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Layanan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($pengaduan->currentPage() - 1) * $pengaduan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">{{ $item->nama_pelapor }}</td>
                            <td class="whitespace-nowrap">
                                {{ $item->tanggal_masuk }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->klasifikasi_layanan->nama_klasifikasi }}
                            </td>
                            <td class="whitespace-nowrap">
                                @if ($item->status_layanan->id === 1)
                                    <span class="badge bg-success border-0">{{ $item->status_layanan->nama_status }}</span>
                                @elseif ($item->status_layanan->id === 2)
                                    <span class="badge bg-warning border-0">{{ $item->status_layanan->nama_status }}</span>
                                @else
                                    <span class="badge bg-secondary border-0">{{ $item->status_layanan->nama_status }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('pengaduan.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('pengaduan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        id="{{ $item->id }}"
                                        class="btn-danger col" 
                                        url_route="{{ route('pengaduan.destroy', $item->id) }}"
                                        component_type="modal_delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#{{ $item->id }}ModalConfirmDelete"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                </div>
                            </>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Data pengaduan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$pengaduan" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>