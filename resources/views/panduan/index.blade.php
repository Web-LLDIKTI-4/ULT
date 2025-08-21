<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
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
        <div class="border rounded-3 overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 50px;">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Panduan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($panduan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($panduan->currentPage() - 1) * $panduan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">{{ $item->judul }}</td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    @if (auth()->user()->roles->id === 1)
                                        <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('panduan.edit', $item->id) }}'">
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button" 
                                            id="{{ $item->id }}"
                                            class="btn-danger col" 
                                            url_route="{{ route('panduan.destroy', $item->id) }}"
                                            component_type="modal_delete" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#{{ $item->id }}ModalConfirmDelete"
                                        >
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('panduan.detail', $item->id) }}'">
                                            Lihat Panduan
                                        </x-button>
                                    @endif
                                </div>
                            </>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Data panduan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$panduan" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>