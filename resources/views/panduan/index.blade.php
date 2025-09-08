<x-app>
    <x-slot:title>Panduan</x-slot:title>

    <x-alert />
    <div class="card p-3">
        @if (auth()->user()->roles->id === 1)
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-5">
                <x-button 
                    type="button" 
                    class="btn-primary text-white" 
                    onclick="window.location.href='{{ route('panduan.create') }}'"
                >
                    <i class="ti ti-plus"></i> Tambah Panduan
                </x-button>
                <div class="d-flex flex-column flex-md-row justify-content-end gap-3">
                    <x-button 
                        type="button"
                        class="btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalFileImport"
                    >
                        <i class="ti ti-file-import"></i> Import
                    </x-button>
                    <x-modal-file-import 
                        action="{{ route('panduan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Panduan" 
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                    />
                    <x-button 
                        type="button"
                        onclick="window.location.href='{{ route('panduan.export') }}'"
                        class="btn-success text-white" 
                    >
                        <i class="ti ti-file-export"></i> Export
                    </x-button>
                </div>
            </div>
        @endif
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('panduan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('panduan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <x-table :data="$panduan">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Panduan</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Panduan</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-auto">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($panduan as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($panduan->currentPage() - 1) * $panduan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $item->judul }}
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="bg-light">
                            <div class="d-flex gap-3 mt-2">
                                <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('panduan.detail', $item->id) }}'">
                                    Lihat
                                </x-button>

                                @if (auth()->user()->roles->id === 1)
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('panduan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        class="btn-danger col"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($panduan->currentPage() - 1) * $panduan->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->judul }}</td>
                        <td>
                            <div class="d-flex flex-column flex-md-row gap-3 mt-2">
                                <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('panduan.detail', $item->id) }}'">
                                    Lihat
                                </x-button>

                                @if (auth()->user()->roles->id === 1)
                                    <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('panduan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        class="btn-danger col" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data panduan tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="3" class="text-center text-muted py-4">Data panduan tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($panduan as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('panduan.destroy', $item->id) }}" />
    @endforeach
</x-app>