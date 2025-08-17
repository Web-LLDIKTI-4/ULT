<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Klasifikasi Layanan</x-slot:title>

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
        <div class="d-flex justify-content-between gap-3 mb-5">
            <x-button 
                type="button" 
                class="btn-primary text-white" 
                onclick="window.location.href='{{ route('klasifikasi-layanan.create') }}'"
            >
                <i class="ti ti-plus"></i> Tambah Klasifikasi Layanan
            </x-button>
            <div class="d-flex gap-2">
                <form action="{{ route('klasifikasi-layanan.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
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
                    onclick="window.location.href='{{ route('klasifikasi-layanan.export') }}'"
                    class="btn-success text-white" 
                >
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('klasifikasi-layanan.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('klasifikasi-layanan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 20px;">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Klasifikasi</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 20px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($klasifikasi_layanan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($klasifikasi_layanan->currentPage() - 1) * $klasifikasi_layanan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">{{ $item->nama_klasifikasi }}</td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('klasifikasi-layanan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        id="{{ $item->id }}"
                                        class="btn-danger col" 
                                        url_route="{{ route('klasifikasi-layanan.destroy', $item->id) }}"
                                        component_type="modal_delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#{{ $item->id }}ModalConfirmDelete"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Data Klasifikasi Layanan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$klasifikasi_layanan" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>