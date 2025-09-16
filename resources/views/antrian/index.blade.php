<x-app>
    <x-slot:title>Data Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <div class="d-flex flex-column flex-md-row gap-3 col">
                <form action="{{ route('antrian.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="limit">Tampilkan</label>
                    <select id="limit" name="limit" class="form-select w-auto mx-0 md:mx-2" onchange="this.form.submit()">
                        @foreach([5, 10, 25, 50, 100] as $limit)
                            <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                    <span>data per halaman</span>
                </form>
                <form action="{{ route('antrian.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select id="created_at" name="created_at" class="form-select w-full md:w-auto mx-0 md:mx-2" onchange="this.form.submit()">
                        <option value="today" {{ request('created_at') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="all" {{ request('created_at') == 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                </form>
                <form action="{{ route('antrian.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select id="status" name="status" class="form-select w-full md:w-auto mx-0 md:mx-2" onchange="this.form.submit()">
                        <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>Menunggu</option>
                        <option value="served" {{ request('status') == 'served' ? 'selected' : '' }}>Dipanggil</option>
                        <option value="finished" {{ request('status') == 'finished' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </form>
            </div>
            <form action="{{ route('antrian.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Cari Antrian...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        {{-- Datables --}}
        <x-table :data="$queues">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Antrian</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No Antrian</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loket Pelayanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Pelayanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">Waktu Selesai</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queues as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($queues->currentPage() - 1) * $queues->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $item->number }}
                            <br />
                            @if ($item->status === 'waiting')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif ($item->status === 'served')
                                <span class="badge bg-info">Dipanggil</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td class="whitespace-nowrap bg-light text-center" colspan="2">
                            <x-button 
                                type="button" 
                                class="btn-danger col text-white"  
                                data-bs-toggle="modal" 
                                data-bs-target="#modalDataDelete{{ $item->id }}"
                            >
                                <i class="ti ti-trash"></i>
                            </x-button>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $item->number }}
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($item->counter)
                                {{ $item->counter->name }}
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($item->status === 'waiting')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif ($item->status === 'served')
                                <span class="badge bg-info">Dipanggil</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($item->called_at)
                                {{ \Carbon\Carbon::parse($item->called_at)->format('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($item->finished_at)
                                {{ \Carbon\Carbon::parse($item->finished_at)->format('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            <x-button 
                                type="button" 
                                class="btn-danger col text-white"  
                                data-bs-toggle="modal" 
                                data-bs-target="#modalDataDelete{{ $item->id }}"
                            >
                                <i class="ti ti-trash"></i>
                            </x-button>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data antrian tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="6" class="text-center text-muted py-4">Data antrian tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($queues as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('antrian.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>