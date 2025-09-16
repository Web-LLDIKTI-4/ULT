<x-app>
    <x-slot:title>Daftar Layanan Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
            <x-button
                type="button"
                class="btn-primary"
                onclick="window.location.href='{{ route('antrian.services.create') }}'">
                <i class="ti ti-plus me-1"></i>
                Tambah Layanan Antrian
            </x-button>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('antrian.services.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('antrian.services.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search services...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        {{-- Datables --}}
        <x-table :data="$services">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Layanan</th>
                </tr>

                {{-- Dekstop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto text-center">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Nama Layanan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Prefix</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap">
                            {{ $item->name }}
                            <br />
                            Prefix: {{ $item->prefix }}
                            <br />
                            Status: 
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="collapse d-md-none" id="collapse-{{ $item->id }}">
                        <td class="text-center bg-light" colspan="2" class="p-0">
                            <x-button 
                                type="button" 
                                class="btn-primary col text-white"
                                onclick="window.location.href='{{ route('antrian.services.edit', $item->id) }}'">
                                <i class="ti ti-pencil"></i>
                            </x-button>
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

                    {{-- Dekstop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $item->name }}</td>
                        <td class="text-center">{{ $item->prefix }}</td>
                        <td class="text-center">
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="d-flex gap-2 justify-content-center">
                            <x-button 
                                type="button" 
                                class="btn-primary col text-white"
                                onclick="window.location.href='{{ route('antrian.services.edit', $item->id) }}'">
                                <i class="ti ti-pencil"></i>
                            </x-button>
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
                        <td colspan="2" class="text-center d-md-none d-table-cell">Tidak ada pelayanan.</td>
                        <td colspan="5" class="text-center d-none d-md-table-cell">Tidak ada pelayanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($services as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            modal_text="Jika data ini dihapus data yang terhubung dengan data ini akan terhapus." 
            url_route="{{ route('antrian.services.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>