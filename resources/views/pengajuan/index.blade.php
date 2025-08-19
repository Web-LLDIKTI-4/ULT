<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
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
        @if (auth()->user()->roles->jenis_role === 'SEKRETARIS' || auth()->user()->roles->jenis_role === 'SUPERADMIN')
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
                    onclick="window.location.href='{{ route('pengajuan.export') }}'"
                    class="btn-custom btn-success text-white" 
                >
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            </div>
        @endif
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
                <select id="status" name="status" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    <option value="">- Pilih Status -</option>
                    <option value="pending">Menunggu Disetujui</option>
                    <option value="approved">Disetujui</option>
                    <option value="declined">Ditolak</option>
                </select>
                <select id="sort" name="sort" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    <option value="">- Sortir Data -</option>
                    <option value="newer">Terbaru</option>
                    <option value="older">Terlama</option>
                </select>
            </form>
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm mb-3">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengusul</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">{{ $item->user->name }}</td>
                            <td class="whitespace-nowrap">
                                {{ $item->created_at->format('d F Y H:i') }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->perihal }}
                            </td>
                            <td class="whitespace-nowrap">
                                @if ($item->status === 'pending')
                                    <span class="badge bg-warning border-0">Menunggu Disetujui</span>
                                @elseif ($item->status === 'approved')
                                    <span class="badge bg-success border-0">Disetujui</span>
                                @else
                                    <span class="badge bg-danger border-0">Ditolak</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <x-button type="button" class="btn-custom btn-info col" onclick="window.location.href='{{ route('pengajuan.edit', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data pengajuan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$pengajuan" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>
