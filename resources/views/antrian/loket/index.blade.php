<x-app>
    <x-slot:title>Loket</x-slot:title>

    <x-alert />
    <div class="card p-3">
        @if(auth()->user()->id == 1)
            <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
                <x-button
                    type="button"
                    class="btn-primary"
                    onclick="window.location.href='{{ route('antrian.loket.create') }}'">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Data
                </x-button>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
                <form action="{{ route('antrian.loket.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="limit">Tampilkan</label>
                    <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                        @foreach([5, 10, 25, 50, 100] as $limit)
                            <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                    <span>data per halaman</span>
                </form>
                <x-search-form-data 
                    :route="route('antrian.loket.index')" 
                    placeholder="Cari loket..."
                />
            </div>
        @endif

        {{-- Datables --}}
        <x-table :data="$lokets">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Loket</th>
                </tr>

                {{-- Dekstop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto text-center">Nama Loket</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Nama Penerima</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Nomor Antrian Saat</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokets as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap">
                            {{ $item->name }}
                            <br />
                            @if ($item->is_active)
                                @if ($item->servingQueue)
                                    <span class="badge bg-success">Sedang Melayani</span>
                                @else
                                    <span class="badge bg-danger">Tidak Sedang Melayani</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td class="whitespace-nowrap bg-light text-center" colspan="2">
                            <x-button 
                                type="button" 
                                class="btn-primary text-white"
                                onclick="window.location.href='{{ route('antrian.loket.edit', $item->id) }}'">
                                <i class="ti ti-pencil"></i>
                            </x-button>
                            <x-button 
                                type="button" 
                                class="btn-danger text-white"  
                                data-bs-toggle="modal" 
                                data-bs-target="#modalDataDelete{{ $item->id }}"
                            >
                                <i class="ti ti-trash"></i>
                            </x-button>
                        </td>
                    </tr>

                    {{-- Dekstop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="text-center">{{ $item->name }}</td>
                        <td class="text-center">{{ $item->user->name }}</td>
                        <td class="text-center">
                            {{ $item->servingQueue->number ?? 'Tidak Ada Antrian' }}
                        </td>
                        <td class="text-center">
                            @if ($item->is_active)
                                @if ($item->servingQueue)
                                    <span class="badge bg-success">Sedang Melayani</span>
                                @else
                                    <span class="badge bg-danger">Tidak Sedang Melayani</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="d-flex gap-3 justify-content-center">
                            @if (auth()->user()->roles->id == 1)
                                <x-button 
                                    type="button" 
                                    class="btn-primary text-white"
                                    onclick="window.location.href='{{ route('antrian.loket.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $item->id }}"
                                >
                                    <i class="ti ti-trash"></i>
                                </x-button>
                            @else 
                                @if ($item->is_active)
                                    @if (!$item->servingQueue)
                                        <x-button 
                                            type="button" 
                                            id="btnCalled"
                                            class="btn-success col text-white"
                                            component_type="loading"
                                            onclick="window.location.href='{{ route('antrian.loket.called', $item->id) }}'">
                                            Panggil Antrian Berikutnya
                                        </x-button>
                                    @else
                                        <x-button 
                                            type="button" 
                                            class="btn-success col text-white"
                                            onclick="window.location.href='{{ route('antrian.loket.finished', $item->id) }}'">
                                            Selesai Melayani
                                        </x-button>
                                    @endif
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center">Tidak ada loket antrian.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="6" class="text-center">Tidak ada loket antrian.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($lokets as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('antrian.loket.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>