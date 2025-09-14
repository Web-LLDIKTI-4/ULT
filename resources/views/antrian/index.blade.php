<x-app>
    <x-slot:title>Data Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <div class="d-flex flex-column flex-md-row gap-3 col">
                <form action="{{ route('antrian.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="limit">Tampilkan</label>
                    <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                        @foreach([5, 10, 25, 50, 100] as $limit)
                            <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                    <span>data per halaman</span>
                </form>
                <form action="{{ route('antrian.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select id="created_at" name="created_at" class="form-select w-auto mx-2" onchange="this.form.submit()">
                        <option value="today" {{ request('created_at') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="all" {{ request('created_at') == 'all' ? 'selected' : '' }}>Semua</option>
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
                <tr>
                    <th class="text-center">No Antrian</th>
                    <th class="text-center">Loket Pelayanan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Waktu Pelayanan</th>
                    <th class="text-center">Waktu Selesai</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queues as $item)
                    <tr>
                        <td class="text-center">{{ $item->number }}</td>
                        <td class="text-center">{{ $item->services->name }}</td>
                        <td class="text-center">
                            @if ($item->status === 'waiting')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif ($item->status === 'served')
                                <span class="badge bg-info">Dipanggil</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item->called_at)
                                {{ \Carbon\Carbon::parse($item->called_at)->format('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item->finished_at)
                                {{ \Carbon\Carbon::parse($item->finished_at)->format('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td class="d-flex gap-2 justify-content-center">
                            {{-- <x-button 
                                type="button" 
                                class="btn-primary col text-white"
                                onclick="window.location.href='{{ route('antrian.edit', $item->id) }}'">
                                <i class="ti ti-pencil"></i>
                            </x-button> --}}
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
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada antrian.</td>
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