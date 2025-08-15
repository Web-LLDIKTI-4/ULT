<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_landscape }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Pengusul Dashboard</x-slot:title>
    <x-slot:breadcrumb>History Pengajuan</x-slot:breadcrumb>

    <div class="card p-3">
        <div class="d-flex justify-content-end gap-3 mb-5">
            <x-button 
                type="button"
                class="btn-custom btn-success text-whit" 
            >
                <i class="ti ti-file-export me-1"></i> Export
            </x-button>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('pengusul.history.index') }}" method="GET">
                <select name="limit" class="form-select" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('pengusul.history.index') }}" method="GET" class="d-flex gap-2">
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
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Rencana Pertemuan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Rencana Pertemuan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->created_at->format('d F Y, H:i') }} WIB
                            </td>
                            <td class="whitespace-nowrap text-center">
                                {{ \Carbon\Carbon::parse($item->tanggal_pertemuan)->format('d F Y') }}
                            </td>
                            <td class="whitespace-nowrap text-center">
                                {{ \Carbon\Carbon::parse($item->waktu_pertemuan_start)->locale('id')->isoFormat('HH:mm') }} 
                                - 
                                {{ \Carbon\Carbon::parse($item->waktu_pertemuan_end)->locale('id')->isoFormat('HH:mm') }} WIB
                            </td>
                            <td class="whitespace-nowrap text-center">
                                {{ $item->perihal }}
                            </td>
                            <td class="whitespace-nowrap text-center">
                                @if ($item->status === 'pending')
                                    <span class="badge bg-warning border-0">Menunggu Disetujui</span>
                                @elseif ($item->status === 'approved')
                                    <span class="badge bg-success border-0">Disetujui</span>
                                @else
                                    <span class="badge bg-danger border-0">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Data pengajuan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app>
