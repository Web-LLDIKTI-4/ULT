<x-app>
    <x-slot:title>Kategori Pelapor</x-slot:title>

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
        <div class="d-flex justify-content-end gap-3 mb-5">
            <x-button 
                type="button" 
                class="btn-primary text-white" 
                onclick="window.location.href='{{ route('kategori-pelapor.create') }}'"
            >
                <i class="ti ti-plus"></i> Tambah Kategori Pelapor
            </x-button>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('kategori-pelapor.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('kategori-pelapor.index') }}" method="GET" class="d-flex gap-2" id="searchForm" autocomplete="off">
                <input type="text" name="query" class="form-control" placeholder="Cari kategori..." id="searchInput" value="{{ request('query') }}">
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let timer;
                    const input = document.getElementById('searchInput');
                    const form = document.getElementById('searchForm');
                    input.addEventListener('input', function () {
                        clearTimeout(timer);
                        timer = setTimeout(() => {
                            form.submit();
                        }, 400); // debounce 400ms
                    });
                });
            </script>
        </div>
        <!-- Desktop Table -->
        <x-table :data="$kategori_pelapor">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori_pelapor as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($kategori_pelapor->currentPage() - 1) * $kategori_pelapor->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->nama_kategori }}</td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td colspan="2" class="whitespace-nowrap bg-light">
                            <div class="mt-2">
                                <div class="d-flex justify-content-center gap-3">
                                    <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('kategori-pelapor.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    
                                    @if ($item->id > 5)
                                        <x-button 
                                            type="button" 
                                            class="btn-danger"  
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDataDelete{{ $item->id }}"
                                        >
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap">
                            {{ $loop->iteration + ($kategori_pelapor->currentPage() - 1) * $kategori_pelapor->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->nama_kategori }}</td>
                        <td colspan="2" class="whitespace-nowrap">
                            <div class="d-flex justify-content-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('kategori-pelapor.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>
                                
                                @if ($item->id > 5)
                                    <x-button 
                                        type="button" 
                                        class="btn-danger"  
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data kategori pelapor tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="3" class="text-center text-muted py-4">Data kategori pelapor tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($kategori_pelapor as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('kategori-pelapor.destroy', $item->id) }}" />
    @endforeach
</x-app>