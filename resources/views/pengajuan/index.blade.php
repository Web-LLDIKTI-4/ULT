<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
    @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
        <x-slot:title>Data Pengajuan Audiensi</x-slot:title>
    @else
        <x-slot:title>Sekretaris Dashboard</x-slot:title>
    @endif

    <x-alert />
    <div class="card p-3">
        @if (auth()->user()->roles->jenis_role === 'SEKRETARIS' || auth()->user()->roles->jenis_role === 'SUPERADMIN')
            <div class="d-flex justify-content-end gap-3 mb-5">
                <form action="{{ route('pengajuan.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" id="importFileInput" hidden>
                    <x-button 
                        type="button"
                        class="btn btn-primary"
                        onclick="document.getElementById('importFileInput').click();"
                    >
                        <i class="ti ti-file-import"></i> Import
                    </x-button>
                </form>
                <script>
                    document.getElementById('importFileInput').addEventListener('change', function() {
                        this.form.submit();
                    });
                </script>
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
            </form>
            <form action="{{ route('pengajuan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm">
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
            <div class="mt-4">
                {{ $pengajuan->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</x-app>
